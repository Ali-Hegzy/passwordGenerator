let check = document.querySelectorAll(`[type = "checkbox"]`);
let form = document.querySelector(`form`);
let number = document.querySelector(`[type = "number"]`);


function checkAll(){
    let num = 0;
    for(let i = 0; i < check.length;i++){
        if(check[i].checked == true){
            num+=1;
        }
    }
    return num;
}

function isEmpty(){
    if(checkAll() == 0){
        check[3].checked = true;
    }
}

window.onload = isEmpty();

number.onchange = function(){
    if(number.value < 0){
        number.style.border = "1px solid #ff0000";
        number.classList.add("negative");
        setTimeout(function(){
            number.classList.remove("negative");
        },300);
    }else{
        number.style.border = "none";
    }
}

form.onsubmit = function(e){
    if(number.value < 0){
        e.preventDefault();
        
        let box = document.createElement("div");
        let message = document.createTextNode("Negative length is not allowed");
        let close = document.createElement("div");

        close.append("CLOSE")
        close.classList.add("close");

        close.onclick = function(){
            box.remove();
        }

        box.append(message);
        box.append(close);

        box.classList.add("alert");

        document.body.prepend(box);
    }
}
