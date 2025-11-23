
function changeSidebarColor() {
    const sidebar = document.querySelector('.sidebar');
    
    const colors = ['#4CAF50', '#2196F3', '#FF5722', '#9C27B0', '#FFEB3B','#34495e'];
    const randomColor = colors[Math.floor(Math.random() * colors.length)];
    sidebar.style.backgroundColor = randomColor;
}
