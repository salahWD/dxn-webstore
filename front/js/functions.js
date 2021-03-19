function $(selector, output = "notArray") {
  let elements = document.querySelectorAll(selector);
  if (elements.length > 1) {
    return elements;
  }else if (elements.length == 1) {
    if (output == "array") {
      return elements;
    }else {
      return elements[0];
    }
  }else {
    return undefined;
  }
}