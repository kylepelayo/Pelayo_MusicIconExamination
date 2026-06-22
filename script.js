function showMessage() {

    document.querySelector(".about").scrollIntoView({
        behavior: "smooth"
    });

}

function playSong() {

    document.getElementById("song").play();

}

function contactMessage() {

    alert("Your message is being sent!");

}

window.onload = function () {

    let songs =
    document.querySelectorAll("#tracklist li");

    document.getElementById("songCount").innerHTML =
    "Total Songs: " + songs.length;

}