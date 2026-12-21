function getParam(name) {
  var query = window.location.search;
  if (query === "") { return null; }
  var parts = query.substring(1).split("&");
  for (var i = 0; i < parts.length; i++) {
    var pair = parts[i].split("=");
    if (pair[0] === name) {
      if (pair.length > 1) { return decodeURIComponent(pair[1]); }
      return "";
    }
  }
  return null;
}
