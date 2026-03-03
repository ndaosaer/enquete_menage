// =============================
// REGIONS DU SENEGAL
// =============================

const regionsSenegal = {
    "Dakar": ["Dakar", "Guediawaye", "Pikine", "Rufisque"],
    "Thiès": ["Thiès", "Mbour", "Tivaouane"],
    "Saint-Louis": ["Saint-Louis", "Dagana", "Podor"],
    "Diourbel": ["Diourbel", "Bambey", "Mbacke"],
    "Louga": ["Louga", "Kebemer", "Linguere"],
    "Fatick": ["Fatick", "Foundiougne", "Gossas"],
    "Kaolack": ["Kaolack", "Nioro", "Guinguineo"],
    "Kaffrine": ["Kaffrine", "Birkelane", "Malem Hodar"],
    "Tambacounda": ["Tambacounda", "Bakel", "Goudiry"],
    "Kedougou": ["Kedougou", "Salemata", "Saraya"],
    "Kolda": ["Kolda", "Velingara", "Medina Yoro"],
    "Sedhiou": ["Sedhiou", "Bounkiling", "Goudomp"],
    "Ziguinchor": ["Ziguinchor", "Bignona", "Oussouye"],
    "Matam": ["Matam", "Kanel", "Ranerou"]
};

// =============================
// REMPLIR REGIONS
// =============================

document.addEventListener("DOMContentLoaded", function () {

    const regionSelect = document.getElementById("region");
    const communeSelect = document.getElementById("commune");

    if (regionSelect) {

        Object.keys(regionsSenegal).forEach(region => {
            let option = document.createElement("option");
            option.value = region;
            option.textContent = region;
            regionSelect.appendChild(option);
        });

        regionSelect.addEventListener("change", function () {

            communeSelect.innerHTML = '<option value="">-- Commune --</option>';

            if (regionsSenegal[this.value]) {
                regionsSenegal[this.value].forEach(commune => {
                    let option = document.createElement("option");
                    option.value = commune;
                    option.textContent = commune;
                    communeSelect.appendChild(option);
                });
            }
        });
    }

    // =============================
    // VALIDATIONS INTELLIGENTES
    // =============================

    const form = document.getElementById("formMenage");

    if (form) {

        form.addEventListener("submit", function (e) {

            const age = document.getElementById("age_chef").value;
            const nb = document.getElementById("nb_membres").value;
            const revenu = document.getElementById("revenu").value;
            const date = document.getElementById("date_enquete").value;

            const today = new Date().toISOString().split("T")[0];

            if (age < 18 || age > 100) {
                alert("L'âge du chef doit être entre 18 et 100 ans.");
                e.preventDefault();
            }

            if (nb < 1) {
                alert("Un ménage doit avoir au moins 1 membre.");
                e.preventDefault();
            }

            if (revenu < 0) {
                alert("Le revenu ne peut pas être négatif.");
                e.preventDefault();
            }

            if (date > today) {
                alert("La date d'enquête ne peut pas être dans le futur.");
                e.preventDefault();
            }

            if (!confirm("Confirmer l'enregistrement ?")) {
                e.preventDefault();
            }
        });
    }

    // =============================
    // CODE MENAGE AUTO
    // =============================

    const codeInput = document.getElementById("code_menage");

    if (codeInput) {
        codeInput.value = "MEN-" + Date.now().toString().slice(-6);
    }

});