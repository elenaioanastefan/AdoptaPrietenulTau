// // Toggling the sidebar menu
// $(document).ready(function () {
//   $("#sideBarCollapse").on("click", function () {
//     $("#sidebar").toggleClass("active");
//   });
// });

// var editModal = new bootstrap.Modal(document.getElementById("editModal"));
// edits = document.getElementsByClassName("edit");
// Array.from(edits).forEach((element) => {
//   element.addEventListener("click", (e) => {
//     tr = e.target.parentNode.parentNode;
//     pet_id = tr.getElementsByTagName("td")[0].innerText;
//     pet_name = tr.getElementsByTagName("td")[1].innerText;
//     age = tr.getElementsByTagName("td")[2].innerText;
//     gender = tr.getElementsByTagName("td")[3].innerText;
//     animalType = tr.getElementsByTagName("td")[4].innerText;
//     coatLength = tr.getElementsByTagName("td")[5].innerText;
//     color = tr.getElementsByTagName("td")[6].innerText;
//     characteristic = tr.getElementsByTagName("td")[7].innerText.split(", ");
//     description = tr.getElementsByTagName("td")[8].innerText;
//     pet_status = tr.getElementsByTagName("td")[9].innerText;

//     idEdit.value = pet_id;
//     petnameEdit.value = pet_name;
//     ageEdit.value = age;
//     if (gender=='Mascul') {
//       Mascul.setAttribute("checked", true);
//     } else {
//       Femelă.setAttribute("checked", true);
//     }
//     animalTypeEdit.value = animalType;
//     coatEdit.value = coatLength;
//     colorEdit.value = color;
//     if (pet_status=='Adopted') {
//       adopted.setAttribute("checked", true);
//     } else {
//       not_adopted.setAttribute("checked", true);
//     }
//     descriptionEdit.value = description;

//     const characteristicEdit=document.querySelectorAll('input[type="checkbox"]');
//     for(let i=0;i<characteristicEdit.length;i++){
//       if(characteristic.includes(characteristicEdit[i].value)){
//         characteristicEdit[i].setAttribute('checked',true);
//       }
//       else{
//         characteristicEdit[i].removeAttribute('checked');
//       }
//     }

//     // Toggle the Modal
//     editModal.toggle();
//   });
// });

// let validPetName = false;
// let validColor = false;
// let validDescription = false;

// let updateBtn = document.getElementById("update-btn");
// updateBtn.addEventListener("click", (e) => {
//   let petname = document.getElementById("petnameEdit");
//   let color = document.getElementById("colorEdit");
//   let description = document.getElementById("descriptionEdit");

//   // Pet Name
//   if (validateName(petname.value)) {
//     validPetName = true;
//     petname.classList.remove("is-invalid");
//     petname.nextElementSibling.classList.add("d-none");
//   } else {
//     validPetName = false;
//     petname.nextElementSibling.classList.remove("d-none");
//     petname.classList.add("is-invalid");
//   }

//   // Color
//   if (validateName(color.value)) {
//     validColor = true;
//     color.classList.remove("is-invalid");
//     color.nextElementSibling.classList.add("d-none");
//   } else {
//     validColor = false;
//     color.nextElementSibling.classList.remove("d-none");
//     color.classList.add("is-invalid");
//   }

//   // Description
//   if (validateDescription(description.value)) {
//     validDescription = true;
//     description.classList.remove("is-invalid");
//     description.nextElementSibling.classList.add("d-none");
//   } else {
//     validDescription = false;
//     description.nextElementSibling.classList.remove("d-none");
//     description.classList.add("is-invalid");
//   }

//   if (
//     validPetName ==false ||
//     validColor ==false ||
//     validDescription ==false
//   ) {
//     e.preventDefault();
//   }
// });

// JavaScript universal pentru editarea animalelor - funcționează pentru admin (tabele) și user (carduri)
$(document).ready(function () {
    // Toggling the sidebar menu
    $("#sideBarCollapse").on("click", function () {
        $("#sidebar").toggleClass("active");
    });

    // Modal pentru editare
    var editModal = new bootstrap.Modal(document.getElementById("editModal"));

    // Event listener pentru iconițele de editare
    $('.edit').on('click', function(e) {
        e.preventDefault();
        
        const editIcon = $(this);
        let pet_id, pet_name, age, gender, animalType, coatLength, color, characteristics, description, pet_status;

        // Detectez dacă suntem pe pagina cu tabele (admin) sau carduri (user)
        const parentTr = editIcon.closest('tr');
        
        if (parentTr.length > 0) {
            // PAGINA ADMIN - Date din tabel (td-uri)
            console.log('Detected: Admin page with table structure');
            
            const tr = parentTr[0];
            const tds = tr.getElementsByTagName("td");
            
            pet_id = tds[0].innerText.trim();
            pet_name = tds[1].innerText.trim();
            age = tds[2].innerText.trim();
            gender = tds[3].innerText.trim();
            animalType = tds[4].innerText.trim();
            coatLength = tds[5].innerText.trim();
            color = tds[6].innerText.trim();
            characteristics = tds[7].innerText.trim();
            description = tds[8].innerText.trim();
            pet_status = tds[9].innerText.trim();
            
            // Convertesc statusul din text în număr pentru admin
            if (pet_status === 'Adopted' || pet_status === 'Adoptat') {
                pet_status = '1';
            } else {
                pet_status = '0';
            }
            
        } else {
            // PAGINA USER - Date din atributele data-*
            console.log('Detected: User page with card structure');
            
            pet_id = editIcon.data('id');
            pet_name = editIcon.data('name');
            age = editIcon.data('age');
            gender = editIcon.data('gender');
            animalType = editIcon.data('animal-type');
            coatLength = editIcon.data('coat');
            color = editIcon.data('color');
            characteristics = editIcon.data('characteristics');
            description = editIcon.data('description');
            pet_status = editIcon.data('status');
            
            // Convertesc statusul în string pentru consistență
            pet_status = pet_status ? pet_status.toString() : '0';
        }

        // Debug - afișez valorile în consolă
        console.log('Pet data extracted:', {
            pet_id: pet_id,
            pet_name: pet_name,
            age: age,
            gender: gender,
            animalType: animalType,
            coatLength: coatLength,
            color: color,
            characteristics: characteristics,
            description: description,
            pet_status: pet_status
        });

        // Populez câmpurile din modal
        $('#idEdit').val(pet_id);
        $('#petnameEdit').val(pet_name);
        $('#ageEdit').val(age);
        
        // Verific dacă există câmpul pentru tipul de animal
        if ($('#animalTypeEdit').length) {
            $('#animalTypeEdit').val(animalType);
        }
        
        $('#coatEdit').val(coatLength);
        $('#colorEdit').val(color);
        $('#descriptionEdit').val(description);

        // Setez radio button-ul pentru gen
        $('input[name="genderEdit"]').prop('checked', false); // Resetez toate
        
        // Caut după ID sau după value
        if ($('#Mascul').length && gender === 'Mascul') {
            $('#Mascul').prop('checked', true);
        } else if ($('#Femelă').length && gender === 'Femelă') {
            $('#Femelă').prop('checked', true);
        } else {
            // Fallback - caut după value
            $('input[name="genderEdit"][value="' + gender + '"]').prop('checked', true);
        }

        // Setez radio button-ul pentru status
        $('input[name="statusEdit"]').prop('checked', false); // Resetez toate
        
        if (pet_status == '1') {
            $('#adopted').prop('checked', true);
        } else {
            $('#not_adopted').prop('checked', true);
        }

        // Resetez toate checkbox-urile pentru caracteristici
        $('input[name="characteristic[]"]').prop('checked', false);

        // Setez checkbox-urile pentru caracteristici
        if (characteristics) {
            let characteristicsArray;
            
            // Pentru admin, caracteristicile pot fi separate prin ", "
            // Pentru user, prin ","
            if (characteristics.includes(', ')) {
                characteristicsArray = characteristics.split(', ');
            } else {
                characteristicsArray = characteristics.split(',');
            }
            
            characteristicsArray.forEach(function(characteristic) {
                characteristic = characteristic.trim(); // Elimin spațiile
                $('input[name="characteristic[]"][value="' + characteristic + '"]').prop('checked', true);
            });
        }

        // Deschid modalul
        editModal.show();
    });

    // Validare înainte de submit
    $('#update-btn').on('click', function(e) {
        let isValid = true;
        
        // Validez numele animalului
        let petname = $('#petnameEdit');
        if (!validateName(petname.val())) {
            isValid = false;
            petname.addClass('is-invalid');
            petname.next('.text-danger').removeClass('d-none');
        } else {
            petname.removeClass('is-invalid');
            petname.next('.text-danger').addClass('d-none');
        }

        // Validez culoarea
        let color = $('#colorEdit');
        if (!validateName(color.val())) {
            isValid = false;
            color.addClass('is-invalid');
            color.next('.text-danger').removeClass('d-none');
        } else {
            color.removeClass('is-invalid');
            color.next('.text-danger').addClass('d-none');
        }

        // Validez descrierea
        let description = $('#descriptionEdit');
        if (!validateDescription(description.val())) {
            isValid = false;
            description.addClass('is-invalid');
            description.next('.text-danger').removeClass('d-none');
        } else {
            description.removeClass('is-invalid');
            description.next('.text-danger').addClass('d-none');
        }

        // Verific dacă este selectat un gen
        if (!$('input[name="genderEdit"]:checked').length) {
            isValid = false;
            alert('Selectează genul animalului.');
        }

        // Verific dacă este selectat un status
        if (!$('input[name="statusEdit"]:checked').length) {
            isValid = false;
            alert('Selectează statusul animalului.');
        }

        // Verific dacă sunt selectate caracteristici
        if (!$('input[name="characteristic[]"]:checked').length) {
            isValid = false;
            alert('Selectează cel puțin o caracteristică.');
        }

        if (!isValid) {
            e.preventDefault();
            return false;
        }

        // Debug - afișez datele care vor fi trimise
        console.log('Form data before submit:');
        console.log('ID:', $('#idEdit').val());
        console.log('Name:', $('#petnameEdit').val());
        console.log('Age:', $('#ageEdit').val());
        console.log('Animal Type:', $('#animalTypeEdit').val());
        console.log('Gender:', $('input[name="genderEdit"]:checked').val());
        console.log('Status:', $('input[name="statusEdit"]:checked').val());
        console.log('Color:', $('#colorEdit').val());
        console.log('Description:', $('#descriptionEdit').val());
        
        let selectedCharacteristics = [];
        $('input[name="characteristic[]"]:checked').each(function() {
            selectedCharacteristics.push($(this).val());
        });
        console.log('Characteristics:', selectedCharacteristics);
    });
});

// Funcții de validare
function validateName(name) {
    return name && name.trim().length >= 2;
}

function validateDescription(description) {
    return description && description.trim().length >= 10;
}