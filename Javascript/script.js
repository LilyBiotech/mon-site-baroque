//deux tableaux ayant le même indice i qui vont "avancer" en parallèle. 
//Chaque image (jpg) correspond à un élément du tableau "texte". 

const photos=["versailles2.jpg","Calling-of-st-matthew.jpg", "clavecin.jpg", "basilique_stpierre.jpg", "Shakespeares.jpg"];
const texte=["Chapelle Royale du chateau de Versailles", "La Vocation de Saint Matthieu - Le Caravage", "Clavecin - Instrument emblematique de la periode baroque" ,"Interieur de la Basilique Saint-Pierre de Rome", "Manuscrit de l'oeuvre de William Shakespeare"];

//J'ai utilisé let car c'est une variable qui va changer au cours du programme
let indexActuel = 0;

//document.querySelector va chercher dans la page HTML l'élément qui possède cet id et on garde une référence dans une variable. 

photoElement=document.querySelector("#photoActuelle"); //l'image qui va s'afficher
texteElement=document.querySelector("#imageactuelle"); //affiche la description
btnPrecedent=document.querySelector("#btnPrecedent"); //pour le bouton précédent
btnSuivant=document.querySelector("#btnSuivant"); //pour le bouton suivant
btnDarkmode=document.querySelector("#darkmode"); //pour le boutonn darkmode
theme =document.querySelector("#theme"); //pour le theme CSS

function afficherPhoto(index){
    const photo=photos[index];
    photoElement.src="images/"+photo; //modifie la source de la balise image
    
    texteElement.textContent=texte[index]; //modifie le texte affiché
}

//on attend que l'utilisateur clique sur le bouton suivant pour passer à la photo suivante
btnSuivant.addEventListener("click", function() {
    indexActuel++; //on avance le compteur : on passe à la photo suivante
    
    if(indexActuel>photos.length-1) indexActuel=0;
    afficherPhoto(indexActuel);
});

btnPrecedent.addEventListener("click", function() {
    indexActuel--; //on revient à la photo précédente
    if(indexActuel<photos.length-1) indexActuel=0;
    afficherPhoto(indexActuel);
});

//On attend que l'utilisateur clique sur le bouton Dar Mode pour changer le thème
btnDarkmode.addEventListener("click", function(){
    if(theme.getAttribute("href")=="style.css"){
        theme.setAttribute("href", "style_darkmode.css"); //changement de theme dans la balise link
} else {theme.setAttribute("href", "style.css");}});