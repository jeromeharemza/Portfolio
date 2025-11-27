// Accordéon Single Projet
document.addEventListener("DOMContentLoaded", function() {
    
    const buttons = document.querySelectorAll(".accordeon-btn");
    
    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            const contenu = btn.nextElementSibling;
            const isOpen = btn.classList.contains("active");
            
            // Ferme tous les accordéons
            buttons.forEach(b => {
                b.classList.remove("active");
                b.nextElementSibling.classList.remove("open");
            });
            
            // Ouvre l'accordéon cliqué (sauf s'il était déjà ouvert)
            if (!isOpen) {
                btn.classList.add("active");
                contenu.classList.add("open");
            }
        });
    });
    
});
