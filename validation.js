function validateComplaintForm() {
    const phone = document.getElementById("phone").value.trim();
    if (!/^[0-9]{10}$/.test(phone)) {
        alert("Please enter a valid 10-digit phone number.");
        return false;
    }
    const description = document.getElementById("description").value.trim();
    if (description.length < 10) {
        alert("Please describe the issue in at least 10 characters.");
        return false;
    }
    return true;
}
