const nameElements = document.querySelector('.name_user');
const logout = document.querySelector('.logout');
if (nameElements)nameElements.textContent =localStorage.getItem('name') || '';

if( logout){
    logout.addEventListener('click', (e) => {
        localStorage.clear();        
        window.location.href = '../../main/index.php';
    });
}