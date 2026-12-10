document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.card-livre');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();

            cards.forEach(card => {
                const title = card.getAttribute('data-title') || '';
                const author = card.getAttribute('data-author') || '';

                if (title.includes(query) || author.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});
//--- Résultat ---
document.addEventListener('DOMContentLoaded', () => {
    // Effet visuel au survol ou à l'interaction sur les cartes de résultats
    const resultCards = document.querySelectorAll('.result-card');

    resultCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            const arrow = card.querySelector('.result-arrow');
            if (arrow) arrow.style.color = '#ffffff';
        });

        card.addEventListener('mouseleave', () => {
            const arrow = card.querySelector('.result-arrow');
            if (arrow) arrow.style.color = '#a0aec0';
        });
    });
});
//---Dtails---
document.addEventListener('DOMContentLoaded', () => {
    const btnAction = document.getElementById('btnAction');

    if (btnAction) {
        btnAction.addEventListener('click', () => {
            const bookId = btnAction.getAttribute('data-id');
            alert(`Demande transmise pour le livre ID #${bookId}.`);
        });
    }
});
//--- Liste de lecture ---
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('wishlistContainer');

    if (container) {
        renderWishlist();
    }

    function renderWishlist() {
        const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [
            { id: 1, titre: "Le Petit Prince", auteur: "Auteur du livre" },
            { id: 2, titre: "L'Étranger", auteur: "Auteur du livre" }
        ];

        if (wishlist.length === 0) {
            container.innerHTML = `<p style="color: #a0aec0; text-align: center; padding: 20px;">Votre liste de lecture est vide.</p>`;
            return;
        }

        container.innerHTML = wishlist.map(item => `
            <div class="wishlist-card" data-id="${item.id}">
                <div class="wishlist-card-info">
                    <div class="wishlist-icon-box">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div>
                        <h3 class="wishlist-title">${escapeHtml(item.titre)}</h3>
                        <p class="wishlist-author">${escapeHtml(item.auteur)}</p>
                    </div>
                </div>
                <button class="btn-delete-item" onclick="removeFromWishlist(${item.id})" title="Supprimer">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        `).join('');
    }

    window.removeFromWishlist = function(id) {
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        wishlist = wishlist.filter(item => item.id !== id);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        renderWishlist();
    };

    function escapeHtml(str) {
        return str ? str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;") : '';
    }
});

// --- l'Administration ---
//--- Livre ---
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('adminSearch');
    if (!searchInput) return;

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.custom-table tbody tr');

        rows.forEach(row => {
            const title = row.querySelector('.book-title')?.textContent.toLowerCase() || '';
            const author = row.querySelector('.book-author')?.textContent.toLowerCase() || '';

            if (title.includes(query) || author.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});

// --- Ajouter---
document.addEventListener('DOMContentLoaded', () => {
      const formAjouter = document.querySelector('form');

      if (formAjouter) {
        formAjouter.addEventListener('submit', function(e) {
          const titreInput = document.getElementById('titre');
          const auteurInput = document.getElementById('auteur');
          
          let isValid = true;

          // Réinitialisation de la couleur des bordures
          if (titreInput) titreInput.style.borderColor = '#30363d';
          if (auteurInput) auteurInput.style.borderColor = '#30363d';

          // Validation du Titre
          if (titreInput && titreInput.value.trim() === '') {
            isValid = false;
            titreInput.style.borderColor = '#f85149';
          }

          // Validation de l'Auteur
          if (auteurInput && auteurInput.value.trim() === '') {
            isValid = false;
            auteurInput.style.borderColor = '#f85149';
          }

          if (!isValid) {
            e.preventDefault();
            alert('Veuillez remplir correctement tous les champs obligatoires.');
          }
        });
      }
    });

//--- Modifier ---
    document.addEventListener('DOMContentLoaded', () => {
      const editForm = document.querySelector('form');

      if (editForm) {
        editForm.addEventListener('submit', (e) => {
          const titreInput = document.getElementById('titre');
          const auteurInput = document.getElementById('auteur');

          let isValid = true;
          let errorMessage = '';

          // Validation du titre
          if (!titreInput || titreInput.value.trim() === '') {
            isValid = false;
            errorMessage = 'Le titre du livre est obligatoire.';
            highlightError(titreInput);
          } else {
            removeError(titreInput);
          }

          // Validation de l'auteur
          if (!auteurInput || auteurInput.value.trim() === '') {
            isValid = false;
            if (!errorMessage) errorMessage = "L'auteur du livre est obligatoire.";
            highlightError(auteurInput);
          } else {
            removeError(auteurInput);
          }

          if (!isValid) {
            e.preventDefault();
            showErrorNotification(errorMessage);
            return;
          }

          const submitBtn = editForm.querySelector('.btn-submit');
          if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enregistrement en cours...';
          }
        });
      }

      function highlightError(element) {
        if (element) {
          element.style.borderColor = '#f85149';
          element.style.backgroundColor = 'rgba(248, 81, 73, 0.05)';
        }
      }

      function removeError(element) {
        if (element) {
          element.style.borderColor = '#30363d';
          element.style.backgroundColor = '#0d1117';
        }
      }

      function showErrorNotification(message) {
        let alertBox = document.querySelector('.alert-error');
        
        if (!alertBox) {
          alertBox = document.createElement('div');
          alertBox.className = 'alert-error';
          const adminCard = document.querySelector('.admin-card');
          const header = document.querySelector('.admin-header');
          if (adminCard && header) {
            adminCard.insertBefore(alertBox, header.nextSibling);
          }
        }
        
        alertBox.textContent = message;
      }
    });