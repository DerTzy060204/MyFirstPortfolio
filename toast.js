// Automatically handle the toast animation
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('toast');
    
    // 1. Show the toast (slight delay to ensure CSS transition works)
    setTimeout(() => {
        toast.classList.add('show-toast');
    }, 100);

    // 2. Hide and remove after 4 seconds
    setTimeout(() => {
        toast.classList.remove('show-toast');
        
        // Remove from DOM entirely after fade out completes
        setTimeout(() => {
            toast.remove();
            // Optional: Clear URL hash if you want to clean the address bar
            history.replaceState(null, null, window.location.pathname); 
        }, 500); 
    }, 4000);
});