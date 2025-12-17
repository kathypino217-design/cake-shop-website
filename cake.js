var div = document.getElementById('order-now');
var display = 0;

function showForm() {

    if(display == 1)
    {
        div.style.display = 'block';
        display = 0;
    }
    else{
        div.style.display = 'none';
        display = 1;
    }
}