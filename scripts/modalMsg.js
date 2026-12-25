const modal = document.getElementById('modal');
const box = modal.querySelector('.modal_box');
const title = document.getElementById('modalTitle');
const text = document.getElementById('modalText');

function showModal (messege, isError = false){
	box.classList.toggle('succsess', !isError);
	box.classList.toggle('error', isError);
	title.textContent = isError? 'Fail':'Succsess';
	text.textContent = messege;
	modal.hidden = false

}

document.('modalClos').onclick = () => modal.hidden = true;
modal.addEventListener('click', e =>{if (e.target === modal) modal.hidden = true;});


document.getElementById('authForm').addEventListener('submit', asinc (e) =>{
	e.preventDefault();
	const form = e.target;


	try{
const res = await, fetch(form.action, {method:'POST', body: new FormData(form) });
const body = await res.text();

	if (!res.ok){
showModal(body || 'Error $(res.status) ', true);
	}
	else {

showModal(body || 'Form sent', false);
		}

	}
	catch (err){

showModal('Network error ' + err.messege, true);
	}
}
);
