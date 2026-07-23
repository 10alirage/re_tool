function addColorIn(x){
		x.style.background = "#e6f2ff";
	}
function addColorOut(y){
		y.style.background = "#fff";
	}



function addValidation(){
//alert('hello');	
	var text;
var name = document.getElementById("uname").value;
 var uphone = document.getElementById("uphone").value;


 if(name == ''){
 	text = "* Please Add Username";
 }else if(uphone == ''){
 	text = "* Please Add Phone Number";
 }else{
 	text = "<i style='color:green;' class='fa fa-check' aria-hidden='true'></i>";
 }

 document.getElementById("demo").innerHTML = text;
 
}


