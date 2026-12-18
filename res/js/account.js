const contentDiv = document.getElementById('content')
const section = document.getElementById('section')

const sectionInfo = document.getElementById('personal-info')
const sectionSecurity = document.getElementById('security')
const sectionAPI = document.getElementById('api')

let content = window.document.baseURI.split('#').at(-1)

function setContent(id) {
    let found = false;
    
    document.querySelectorAll('#content > div').forEach((e, i) => {
        if (e.id == id) {
            e.style.display = 'flex'
            section.setAttribute('style', `--active-id: ${i};`)
            window.location.hash = e.id;
            found = true
        }
        else {
            e.style.display = 'none'
        }
    })

    if (!found) {
        sectionInfo.style.display = 'flex'
        section.setAttribute('style', `--active-id: 0;`)
        window.location.hash = 'personal-info';
    }
}

setContent(content)

document.querySelectorAll('li[tabindex]').forEach(el => {
  el.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') el.click();
  });
});