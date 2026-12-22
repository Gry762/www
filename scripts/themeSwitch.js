const root =document.documentElement;
const btn =document.getElementById('switch');
const saved = localStorage.getItem('theme');

const rootInfo = document.getElementById('rootInfo');
const savedInfo =document.getElementById('savedInfo');

rootInfo.textContent = root;
savedInfo.textContent = saved;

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

document.getElementById('nextInfo').textContent = next;

const value =localStorage.getItem('theme');

document.getElementById('value').textContent  = value + ' QQQ';

});



