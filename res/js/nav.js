const nav = document.querySelector('nav')
const path = window.location.pathname;

const links = ["/", "/become-a-loser/", "/account/", "/mentions-legales/"];
const tag = ["Accueil", "Become a loser", "Mon compte", "Mentions légales"]

links.forEach((url, index) => {
  link = document.createElement('a')
  link.classList.add('nav')
  if (path == url) {
    link.classList.add('here')
  }
  link.href = url
  link.innerText = tag[index]
  nav.appendChild(link)
});