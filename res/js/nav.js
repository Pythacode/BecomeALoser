const nav = document.querySelector('nav')
const path = window.location.pathname;

const links = ["/", "/become-a-loser/", "/mentions-legales/", "/user/"];
const tag = ["Accueil", "Become a loser", "Mentions légales", "Mon compte"]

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