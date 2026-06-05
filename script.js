function validateBooking()
{

    let name = document.getElementById("customer_name").value;
    let phone = document.getElementById("phone").value;
    let room = document.getElementById("room_type").value;

    if(name == ""){
        alert("Please enter your name");
        return false;
    }

    if(phone == ""){
        alert("Please enter your phone number");
        return false;
    }

    if(room == ""){
        alert("Please select a room");
        return false;
    }

    return true;
}