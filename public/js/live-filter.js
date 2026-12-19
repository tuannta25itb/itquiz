(() => {
    const form = document.querySelector("form[data-live-filter]");
    const region = document.querySelector("[data-live-results]");
    if (!form || !region) return;

    const reset = form.querySelector("[data-live-reset]");
    const count = form.querySelector("[data-live-count]");
    let timer = null;
    let ctrl = null;

    // Bỏ onchange="this.form.submit()" cũ của các ô chọn (nó sẽ tải lại cả trang)
    form.querySelectorAll("[onchange]").forEach((el) =>
        el.removeAttribute("onchange"),
    );

    const hasFilter = (url) =>
        [...url.searchParams.keys()].some((k) => k !== "page");

    // Dựng URL từ các ô trong form, bỏ ô trống
    function buildUrl() {
        const url = new URL(location.href);
        url.search = "";
        url.hash = "";

        new FormData(form).forEach((v, k) => {
            if (typeof v === "string" && v.trim() !== "")
                url.searchParams.set(k, v.trim());
        });

        return url;
    }

    async function load(url, push = true) {
        url = new URL(url, location.href);

        ctrl?.abort(); // hủy yêu cầu cũ nếu người dùng gõ tiếp
        const mine = (ctrl = new AbortController());
        region.classList.add("is-loading");

        try {
            const res = await fetch(url, {
                signal: mine.signal,
                credentials: "same-origin",
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });
            if (!res.ok) throw new Error("HTTP " + res.status);

            const doc = new DOMParser().parseFromString(
                await res.text(),
                "text/html",
            );
            const next = doc.querySelector("[data-live-results]");
            if (!next) throw new Error("Thiếu vùng kết quả");

            region.innerHTML = next.innerHTML;

            // Phần tử mới không đi qua AOS nên bỏ thuộc tính để không bị ẩn mãi
            region
                .querySelectorAll("[data-aos]")
                .forEach((el) => el.removeAttribute("data-aos"));
            region.classList.remove("live-in");
            void region.offsetWidth; // ép chạy lại hiệu ứng
            region.classList.add("live-in");

            const newCount = doc.querySelector(
                "form[data-live-filter] [data-live-count]",
            );
            if (count && newCount) count.textContent = newCount.textContent;

            reset?.classList.toggle("d-none", !hasFilter(url));

            if (push && url.href !== location.href)
                history.pushState({ live: true }, "", url);
        } catch (e) {
            if (e.name !== "AbortError") location.href = url; // lỗi mạng: quay về cách tải trang thường
        } finally {
            if (ctrl === mine) region.classList.remove("is-loading");
        }
    }

    // Gõ chữ: đợi 350ms sau khi ngừng gõ (đủ cho gõ tiếng Việt kiểu Telex)
    form.addEventListener("input", (e) => {
        if (e.target.matches('input[type="search"], input[type="text"]')) {
            clearTimeout(timer);
            timer = setTimeout(() => load(buildUrl()), 350);
        }
    });

    // Ô chọn, ô ngày: lọc ngay
    form.addEventListener("change", (e) => {
        if (
            e.target.matches(
                'select, input[type="date"], input[type="checkbox"], input[type="radio"]',
            )
        ) {
            clearTimeout(timer);
            load(buildUrl());
        }
    });

    // Enter hoặc nút Lọc
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        clearTimeout(timer);
        load(buildUrl());
    });

    // Xóa lọc
    reset?.addEventListener("click", (e) => {
        e.preventDefault();
        [...form.elements].forEach((el) => {
            if (!el.name) return;
            if (el.tagName === "SELECT") el.selectedIndex = 0;
            else el.value = "";
        });
        load(reset.href);
    });

    // Phân trang cũng không tải lại trang
    region.addEventListener("click", (e) => {
        const a = e.target.closest(".pagination a[href]");
        if (!a) return;

        e.preventDefault();
        load(a.href);
        region.scrollIntoView({ behavior: "smooth", block: "start" });
    });

    // Nút Back / Forward của trình duyệt
    window.addEventListener("popstate", () => {
        const params = new URL(location.href).searchParams;

        [...form.elements].forEach((el) => {
            if (!el.name) return;
            el.value = params.get(el.name) ?? "";
            if (el.tagName === "SELECT" && el.selectedIndex < 0)
                el.selectedIndex = 0;
        });

        load(location.href, false);
    });
})();
