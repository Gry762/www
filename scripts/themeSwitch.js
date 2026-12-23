const root =document.documentElement;
const btn =document.getElementById('switch');
const saved = localStorage.getItem('theme');


if (saved !== null)
{root.setAttribute('data-theme',saved);}
else if (!root.hasAttribute('data-theme'))
{
	root.setAttribute('data-theme','auto');
};

btn.addEventListener('click',() =>{

const next = root.getAttribute('data-theme') === 'dark' ? 'light':'dark';
root.setAttribute('data-theme', next);

localStorage.setItem('theme', next);


});



