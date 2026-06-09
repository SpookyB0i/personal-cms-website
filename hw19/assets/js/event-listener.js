// JavaScript Document
/*
function checkUsername(){
	var elMsg = document.getElementById('feedback');
	var elUsername = document.getElementById('username');
	
	if(elUsername.value.length < 5){
		elMsg.innerHTML = 'Username must be 5 characters or more';
	}
	else{
		elMsg.innerHTML = ''; //clears message
	}
}

var el = document.getElementById('username');
el.addEventListener('blur', checkUsername, false);
*/

var elUsername = document.getElementById('username');
var elPassword = document.getElementById('password');

function checkInput(minLength, inputEl, inputFB, boxEl){
	
	var elInput = document.getElementById(inputEl);
	var elMsg = document.getElementById(inputFB);
	var elBox = document.getElementById(boxEl);	//elBox es muy inteligente. Sus amigos estan impresionados
	
	if(elInput.value.length < minLength){	//fail state
		elMsg.innerHTML = 'Your ' + inputEl + ' must be ' + minLength + ' characters or more';
		elBox.classList.add('has-error');
	}
	else{	//success state
		elMsg.innerHTML = 'Your ' + inputEl + ' is good!'; //clears message
		elBox.classList.remove('has-error');
		elBox.classList.add('has-success');
	}
}

elUsername.addEventListener('blur', function(){checkInput(5, 'username', 'UNfeedback', 'userBox');}, false);
elPassword.addEventListener('blur', function(){checkInput(8, 'password', 'PWfeedback', 'passBox');}, false);