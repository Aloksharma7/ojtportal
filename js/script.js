const nav = document.querySelector(".nav"),
  searchIcon = document.querySelector("#searchIcon"),
  navOpenBtn = document.querySelector(".navOpenBtn"),
  navCloseBtn = document.querySelector(".navCloseBtn");

searchIcon.addEventListener("click", () => {
  nav.classList.toggle("openSearch");
  nav.classList.remove("openNav");
  if (nav.classList.contains("openSearch")) {
    return searchIcon.classList.replace("uil-search", "uil-times");
  }
  searchIcon.classList.replace("uil-times", "uil-search");
});

navOpenBtn.addEventListener("click", () => {
  nav.classList.add("openNav");
  nav.classList.remove("openSearch");
  searchIcon.classList.replace("uil-times", "uil-search");
});
navCloseBtn.addEventListener("click", () => {
  nav.classList.remove("openNav");
});

// Form JS

const form = document.getElementById("form");
const registration = document.getElementById("registration");
const symbol = document.getElementById("symbol");
const username = document.getElementById("username");
const orgName = document.getElementById("orgName");
const email = document.getElementById("email");
const phone = document.getElementById("phone");
const org_no = document.getElementById("org_no");

form.addEventListener("submit", (e) => {
  e.preventDefault();

  // validateInputs();
  if (validateInputs()) {
    form.submit();
  }
});

const setError = (element, message) => {
  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector(".error");

  errorDisplay.innerText = message;
  inputControl.classList.add("error");
  inputControl.classList.remove("success");
};

const setSuccess = (element) => {
  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector(".error");

  errorDisplay.innerText = "";
  inputControl.classList.add("success");
  inputControl.classList.remove("error");
};

const isValidEmail = (email) => {
  const re =
    /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(String(email).toLowerCase());
};

const validateInputs = () => {
  const usernameValue = username.value.trim();
  const emailValue = email.value.trim();
  const registrationValue = registration.value.trim();
  const symbolValue = symbol.value.trim();
  const orgNameValue = orgName.value.trim();
  const phoneValue = phone.value.trim();
  const orgNoValue = org_no.value.trim();

  let isValid = true;

  if (usernameValue === "") {
    setError(username, "Username is required");
    isValid = false;
  } else {
    setSuccess(username);
  }

  if (registrationValue === "") {
    setError(registration, "Registration No. is required");
    isValid = false;
  } else {
    setSuccess(registration);
  }

  if (symbolValue === "") {
    setError(symbol, "Symbol No. is required");
    isValid = false;
  } else {
    setSuccess(symbol);
  }

  if (orgNameValue === "") {
    setError(orgName, "Organization Name is required");
    isValid = false;
  } else {
    setSuccess(orgName);
  }
  if (phoneValue === "") {
    setError(phone, "Phone No is required");
    isValid = false;
  } else {
    setSuccess(phone);
  }
  if (orgNoValue === "") {
    setError(org_no, "Organization No is required");
    isValid = false;
  } else {
    setSuccess(org_no);
  }

  if (emailValue === "") {
    setError(email, "Email is required");
    isValid = false;
  } else if (!isValidEmail(emailValue)) {
    setError(email, "Provide a valid email address");
    isValid = false;
  } else {
    setSuccess(email);
  }

  // Password Validation if passwordis required
  // if(passwordValue === '') {
  //     setError(password, 'Password is required');
  // } else if (passwordValue.length < 8 ) {
  //     setError(password, 'Password must be at least 8 character.')
  // } else {
  //     setSuccess(password);
  // }

  // if(password2Value === '') {
  //     setError(password2, 'Please confirm your password');
  // } else if (password2Value !== passwordValue) {
  //     setError(password2, "Passwords doesn't match");
  // } else {
  //     setSuccess(password2);
  // }
  return isValid;
};
