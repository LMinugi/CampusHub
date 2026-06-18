function student_signup() {
    var fname = document.getElementById("st_fname");
    var lname = document.getElementById("st_lname");
    var institute = document.getElementById("institute");
    var email = document.getElementById("st_email");
    var password = document.getElementById("st_password");

    var form = new FormData();
    form.append("fname", fname.value);
    form.append("lname", lname.value);
    form.append("institute", institute.value);
    form.append("email", email.value);
    form.append("password", password.value);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState = 4 && request.status == 200) {
            var request = new XMLHttpRequest();
            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var resp = request.responseText;
                    if (resp == "success") {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.onmouseenter = Swal.stopTimer;
                                toast.onmouseleave = Swal.resumeTimer;
                            }
                        });

                        Toast.fire({
                            icon: "error",
                            theme: 'dark',
                            text: "You have registered successfully! Please wait until your account is approved by the administrator."
                        });
                    } else {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.onmouseenter = Swal.stopTimer;
                                toast.onmouseleave = Swal.resumeTimer;
                            }
                        });

                        Toast.fire({
                            icon: "error",
                            theme: 'dark',
                            text: resp
                        });
                    }
                }
            }
        }
    }

    request.open("POST", "student-signup-process.php", true);
    request.send(form);

}
