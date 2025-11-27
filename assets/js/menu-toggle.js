console.log('Menu toggle script chargé !'); // Pour vérifier que le script se charge

document.addEventListener('DOMContentLoaded', function() {
  console.log('DOM Ready !');
  
  const menuToggle = document.getElementById('menu-toggle');
  const navigation = document.getElementById('site-navigation');
  
  console.log('menuToggle:', menuToggle);
  console.log('navigation:', navigation);
  
  if (menuToggle && navigation) {
    console.log('Les éléments existent, ajout du listener');
    
    menuToggle.addEventListener('click', function(e) {
      console.log('CLIC détecté !');
      e.preventDefault();
      
      this.classList.toggle('active');
      navigation.classList.toggle('active');
      
      const isActive = this.classList.contains('active');
      console.log('Menu actif ?', isActive);
      
      this.setAttribute('aria-expanded', isActive);
      document.body.style.overflow = isActive ? 'hidden' : '';
    });
  } else {
    console.error('ERREUR: menuToggle ou navigation introuvable !');
  }
});
