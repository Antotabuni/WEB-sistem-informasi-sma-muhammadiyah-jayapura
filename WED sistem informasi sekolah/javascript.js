
function toggleNotif() {
    let box = document.getElementById("notifPopup");
    box.style.display = box.style.display === "block" ? "none" : "block";

    // Tutup otomatis setelah 4 detik
    setTimeout(() => {
        box.style.display = "none";
    }, 4000);
}
