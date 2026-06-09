// JavaScript Document

var addBtn = document.getElementById('addToList');
var rmvBtn = document.getElementById('removeFromList');
var shoppingList = document.getElementById('shoppingList');
var elInputBox = document.getElementById('inputBox');

let gtg = false;

function addItem(boxEl){
	var newEl, newElText, newElBtn;	
	var elBox = document.getElementById(boxEl);
	
	if(gtg){
		newEl = document.createElement('div');	//will create <div></div>
		newElText = document.createTextNode(elInputBox.value);	//text to be placed inside new div
		newElBtn = document.createElement('button');
		
		newElBtn.setAttribute('id', 'button');
		newElBtn.setAttribute('data-toggle', 'button');
		newElBtn.classList.add("btn");
		newElBtn.classList.add("btn-circle");
		newElBtn.disabled = false;

		//Adds classes to the new div
		newEl.setAttribute('id', 'item');
		newEl.classList.add("alert");
		newEl.classList.add("alert-info");
		
		newEl.appendChild(newElBtn);
		newEl.appendChild(newElText);	//adds the user input to the div

		shoppingList.appendChild(newEl);	//adds the new div to the list
		
		
		var elCounter = document.getElementById('counter');	//gets the counter element
		var currentCount = Number(elCounter.textContent);	//converts string to int
		elCounter.textContent = currentCount + 1;	//increment by 1
		
		elInputBox.value = '';		//clears text box for new input
		gtg=false;	//resets the bool so the user can't spam click "Add Item"
		elBox.classList.remove('has-success');	//resets the styling for the input box

	}
}



function checkInput(minLength, inputEl, inputFB, boxEl){
	
	var elInput = document.getElementById(inputEl);
	var elMsg = document.getElementById(inputFB);
	var elBox = document.getElementById(boxEl);	//elBox es muy inteligente. Sus amigos estan impresionados
	
	if(elInput.value.length < minLength){	//fail state
		elMsg.innerHTML = 'Your item must be ' + minLength + ' characters or more';
		elBox.classList.add('has-error');
		gtg = false;
	}
	else{	//success state
		elMsg.innerHTML = ''; //clears message
		elBox.classList.remove('has-error');
		elBox.classList.add('has-success');
		gtg = true;
	}
}

function removeItem(btnEl, itemEl){
	var elBtn = document.getElementById(btnEl);
	var elItem = document.getElementById(itemEl)
	var elCounter = document.getElementById('counter');
	
	
}

addBtn.addEventListener('click', function(){addItem('inputContainer')}, false);

elInputBox.addEventListener('blur', function(){checkInput(1, 'inputBox', 'feedback', 'inputContainer');}, false);

rmvBtn.addEventListener('click', function(){removeItem('button', 'item')}, false);