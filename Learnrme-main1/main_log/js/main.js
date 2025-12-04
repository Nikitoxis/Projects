const nameElement = document.querySelector('.name_user');
const logoutBtn = document.querySelector('.logout');

if (nameElement) {
    const name = localStorage.getItem('name');
    nameElement.textContent = name ?? '';
}

if (logoutBtn) {
    logoutBtn.addEventListener('click', (e) => {
        e.preventDefault();
        localStorage.clear();
        window.location.href = '/Projects/Learnrme-main1/main/index.php';
    });
}