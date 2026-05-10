
// التحكم في إظهار وإخفاء جدول ساعات العمل
document.getElementById("work-hours-title").onclick = function() {
    var table = document.getElementById("work-hours-table");
    
    // إذا كان الجدول مخفياً، أظهره، وإذا كان ظاهراً، اخفه
    if (table.style.display === "none") {
        table.style.display = "table"; // إظهار الجدول
    } else {
        table.style.display = "none"; // إخفاء الجدول
    }
};

// التحكم في تغيير الصور باستخدام الأزرار
var btn = document.getElementsByClassName("btn");
var banner = document.getElementById("banner");

btn[0].onclick = function() {
    banner.src = "photo_2024-10-07_13-09-30.jpg"; // تغيير الصورة الأولى
    banner.classList.add("zoom");
    setTimeout(function() {
        banner.classList.remove("zoom");
    }, 500);
};

btn[1].onclick = function() {
    banner.src = "photo_2024-10-07_13-09-39.jpg"; // تغيير الصورة الثانية
    banner.classList.add("zoom");
    setTimeout(function() {
        banner.classList.remove("zoom");
    }, 500);
};