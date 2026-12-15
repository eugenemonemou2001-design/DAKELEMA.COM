const formulaire = document.getElementById("registerForm");

formulaire.addEventListener("submit", async function(event) {

    event.preventDefault();

    const nom = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const motDePasse = document.getElementById("password").value;

    try {

        const reponse = await fetch("api/register.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                name: nom,
                email: email,
                password: motDePasse
            })
        });

        const resultat = await reponse.json();

        alert(resultat.message);

        if (reponse.ok) {
            formulaire.reset();
        }

    } catch (erreur) {
        alert("Erreur de connexion au serveur.");
    }