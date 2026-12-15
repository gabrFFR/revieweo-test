
const simplifier = texte => texte.toLowerCase();

document.getElementById('recherche').addEventListener('input', e => {
  
    const recherche = simplifier(e.target.value.trim());

  document.querySelectorAll('.affiche').forEach(affiche => {
    affiche.hidden = !simplifier(affiche.querySelector('img').alt).includes(recherche);
  });
});



