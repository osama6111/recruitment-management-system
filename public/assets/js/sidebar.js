document.addEventListener("DOMContentLoaded", function () {
    let openButton = document.querySelector(".open-toggle");
    let closeButton = document.querySelector(".close-toggle");

    if (!openButton || !closeButton) {
        console.error("الأزرار غير موجودة في الصفحة!");
        return;
    }

    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + value + "; path=/; SameSite=Lax" + expires;
    }

    openButton.addEventListener("click", function (event) {
        event.preventDefault(); // منع التنقل عند الضغط على الرابط
        setCookie("sidebarState", "closed", 30); // تخزين "open" في الكوكي
        console.log("تم تحديث الكوكي: sidebarState=closed");
    });

    closeButton.addEventListener("click", function (event) {
        event.preventDefault(); // منع التنقل عند الضغط على الرابط
        setCookie("sidebarState", "open", 30); // تخزين "closed" في الكوكي
        console.log("تم تحديث الكوكي: sidebarState=open");
    });
});
