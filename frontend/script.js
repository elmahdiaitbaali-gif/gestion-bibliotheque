
const API_URL = "http://127.0.0.1:8000/api/livres";

const listeLivres = document.getElementById("listeLivres");
const livreForm = document.getElementById("livreForm");

// Afficher les livres
async function afficherLivres() {
try {
const response = await fetch(API_URL);
const livres = await response.json();

listeLivres.innerHTML = "";

livres.forEach(livre => {
listeLivres.innerHTML += `
<tr>
<td>${livre.id}</td>
<td>${livre.titre}</td>
<td>${livre.auteur}</td>
<td>${livre.prix} DH</td>
<td>${livre.quantite}</td>
<td>
<button class="btn btn-danger btn-sm" onclick="supprimerLivre(${livre.id})">
Supprimer
</button>
</td>
</tr>
`;
});

} catch (error) {
alert("Erreur lors du chargement des livres");
}
}

// Ajouter un livre
livreForm.addEventListener("submit", async function(e) {
e.preventDefault();

const livre = {
titre: document.getElementById("titre").value,
auteur: document.getElementById("auteur").value,
prix: document.getElementById("prix").value,
quantite: document.getElementById("quantite").value
};

try {
const response = await fetch(API_URL, {
method: "POST",
headers: {
"Content-Type": "application/json",
"Accept": "application/json"
},
body: JSON.stringify(livre)
});

if (response.ok) {
alert("Livre ajouté avec succès !");
livreForm.reset();
afficherLivres();
} else {
alert("Erreur lors de l'ajout du livre");
}

} catch (error) {
alert("Impossible de contacter le serveur");
}
});

// Supprimer un livre
async function supprimerLivre(id) {
if (confirm("Voulez-vous vraiment supprimer ce livre ?")) {
try {
const response = await fetch(`${API_URL}/${id}`, {
method: "DELETE",
headers: {
"Accept": "application/json"
}
});

if (response.ok) {
alert("Livre supprimé avec succès !");
afficherLivres();
} else {
alert("Erreur lors de la suppression");
}

} catch (error) {
alert("Impossible de contacter le serveur");
}
}
}

// Charger les livres au démarrage
afficherLivres();
