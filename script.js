function showError(message)
{
    var box = document.getElementById("js-error");
    box.innerText = message;
    box.style.display = "block";
    return false;
}
function validateRegister() 
{
    var name = document.getElementById("name").value.trim();
    var studentId = document.getElementById("student_id").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirm_password").value;

    if (name == "" || studentId == "" || email == "" || password == "") 
    {
        return showError("Please fill in all the fields.");
    }
    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) 
    {
        return showError("Please enter a valid email address.");
    }
    // shudhu university er email diye register kora jabe
    if (!email.toLowerCase().endsWith("@uttarauniversity.edu.bd"))
    {
        return showError("Please use your university email (example: name@uttarauniversity.edu.bd).");
    }
    if (password.length < 6) 
    {
        return showError("Password must be at least 6 characters.");
    }
    if (password != confirmPassword) 
    {
        return showError("Passwords do not match.");
    }
    return true;
}

function validateComplaint() 
{
    var title = document.getElementById("title").value.trim();
    var location = document.getElementById("location").value.trim();
    var description = document.getElementById("description").value.trim();

    if (title == "" || location == "" || description == "") 
    {
        return showError("Please fill in all the fields.");
    }
    if (description.length < 10) 
    {
        return showError("Description must be at least 10 characters.");
    }
    return true;
}