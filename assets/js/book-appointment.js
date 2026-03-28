document.addEventListener("DOMContentLoaded", function () {
  const petRadios = document.querySelectorAll('input[name="pet_category"]');
  const serviceSelect = document.getElementById("main_service");
  const sizeSelect = document.getElementById("pet_size");

  const dogServices = [
    "Dog Essential Package",
    "Dog Classic Package",
    "Dog Ab's Special Package",
    "Dog Haircut Only",
    "Dog Puppy Bath & Blow Dry",
    "Dog Puppy Full Basic Puppy Package",
    "Dog Puppy Hair Cut"
  ];

  const catServices = [
    "Cat Essentials Package",
    "Cat Classic Package",
    "Cat Ab's Special Package",
    "Cat Haircut Only"
  ];

  const dogSizes = ["Small", "Large", "Giant", "Puppy"];
  const catSizes = ["Adult Cat", "Kitten"];

  function fillSelect(select, values, firstText) {
    select.innerHTML = "";

    const firstOption = document.createElement("option");
    firstOption.value = "";
    firstOption.textContent = firstText;
    select.appendChild(firstOption);

    values.forEach(function (item) {
      const option = document.createElement("option");
      option.value = item;
      option.textContent = item;
      select.appendChild(option);
    });
  }

  function updateFields(type) {
    if (type === "Dog") {
      fillSelect(serviceSelect, dogServices, "Select a dog service");
      fillSelect(sizeSelect, dogSizes, "Select dog size/type");
    } else if (type === "Cat") {
      fillSelect(serviceSelect, catServices, "Select a cat service");
      fillSelect(sizeSelect, catSizes, "Select cat size/type");
    }
  }

  petRadios.forEach(function (radio) {
    radio.addEventListener("change", function () {
      updateFields(this.value);
    });
  });
});