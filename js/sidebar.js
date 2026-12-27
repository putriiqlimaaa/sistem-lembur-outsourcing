function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    if (!sidebar) return;
    sidebar.classList.toggle("open");
}

function closeSidebarMenu() {
    const sidebar = document.getElementById("sidebar");
    if (!sidebar) return;
    sidebar.classList.remove("open");
}