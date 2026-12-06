console.log(3);
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
// Enum
const RegErrorsTypes = {
    "username": 0,
    "password": 1,
    "passwords": 2,
    "email": 3,
    "privacy_policy": 4
}

if (document.getElementById("regestration_error").firstElementChild.innerHTML.length > 1) {
    // Error in regestration
    const regModal = new bootstrap.Modal(document.getElementById('registrationModal'));
    regModal.show();
}

document.getElementById('regestration_submit').addEventListener('click', (e) => {
    // e.preventDefault();
    return;
    let form_content = {
        username: document.getElementById("regestration_username").value,
        password: document.getElementById("regestration_password").value,
        confirm_password: document.getElementById("regestration_confirm_password").value,
        email: document.getElementById("regestration_email").value,
        privacy_policy: document.getElementById("PrivacyPolicy").checked
    }
    console.log(form_content);
    let checks;
    try {
        checks = regestration_checks(form_content);
        document.getElementById("regestration_error").innerText = "";
        console.log(5);
    } catch (e) {
        document.getElementById("regestration_error").innerText = e.message;
        return;
    }
    checks = true;
    if (checks) {

    }
})

// TODO: delete
document.getElementById("regestration_username").value = "NoScopeAlex"
document.getElementById("regestration_password").value = "123456a@"
document.getElementById("regestration_confirm_password").value = "123456a@"
document.getElementById("regestration_email").value = "a@sasha.com"
document.getElementById("PrivacyPolicy").checked = 0

function regestration_checks(form_content) {
    // return;
    if (form_content.username == "" || form_content.username.length < 2 || form_content.username.length > 16) {
        throw new Error("Username must contain 3 to 16 letters");
    }
    if (form_content.password == "" || form_content.password.length < 2) {
        throw new Error("Password must contain 3 to 16 letters");
    }
    if (form_content.confirm_password !== form_content.password) {
        throw new Error("Confirm your password");
    }
    if (form_content.privacy_policy == false) {
        throw new Error("Otstosi pliz", RegErrorsTypes.privacy_policy);
    }

    if (!(
        typeof form_content.username == "string"
        || typeof form_content.username == "number"
        || typeof form_content.password == "string"
        || typeof form_content.password == "number"
        || typeof form_content.privacy_policy == "boolean"
        || typeof form_content.confirm_password == "number"
        || typeof form_content.confirm_password == "boolean"
        || typeof form_content.email == "string"
    )) {
        console.log(typeof form_content.username, typeof form_content.password, typeof form_content.privacy_policy);
        throw new Error("Are you a hacker ?!");
    }
    if (form_content.email.split("").indexOf("@") < 0) {
        throw new Error("Your email doesn't seem to be email");
    }
    if (!form_content.password.match(/[0-9]/g)) {
        throw new Error("Your password must contain any number");
    }
    if (!form_content.password.match(/[a-zA-Z]+/g)) {
        throw new Error("Your password must contain any letter");
    }
    if (!form_content.password.match(/[^\w\s]+/g)) {
        throw new Error("Your password must contain any special symbol");
    }

}