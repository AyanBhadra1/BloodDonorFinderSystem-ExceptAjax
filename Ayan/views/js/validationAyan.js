function showError(fieldId, message) {
  var span = document.getElementById(fieldId + "Error");
  if (span !== null) { span.textContent = message; }
  return false;
}

function clearError(fieldId) {
  var span = document.getElementById(fieldId + "Error");
  if (span !== null) { span.textContent = ""; }
  return true;
}

function validNotEmpty(fieldId, message) {
  var value = document.getElementById(fieldId).value.trim();
  if (value === "") { return showError(fieldId, message); }
  return clearError(fieldId);
}

function validPhone(fieldId) {
  var value = document.getElementById(fieldId).value.trim();
  var pattern = /^01[3-9][0-9]{8}$/;
  if (!pattern.test(value)) {
    return showError(fieldId, "Enter a valid Bangladeshi mobile number (11 digits, starts with 01).");
  }
  return clearError(fieldId);
}

function validEmail(fieldId) {
  var value = document.getElementById(fieldId).value.trim();
  var pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!pattern.test(value)) {
    return showError(fieldId, "Enter a valid email address.");
  }
  return clearError(fieldId);
}

function validSelect(fieldId, message) {
  var value = document.getElementById(fieldId).value;
  if (value === "") { return showError(fieldId, message); }
  return clearError(fieldId);
}
