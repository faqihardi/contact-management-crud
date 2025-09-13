// Add Button
const addButton = document.querySelector('#btn-add');
const dialog = document.querySelector('#dialog');
const closeButton = document.querySelector('#btn-exit');

// Delete Button
const deleteButton = document.querySelectorAll('.btn-delete');
const dialogDelete = document.querySelector('#dialog-delete');
const deleteLink = document.querySelector('#delete-link');
const closeButtonDelete = document.querySelector('#btn-exit-delete');

// Add Event
addButton.addEventListener('click', () => dialog.showModal());
closeButton.addEventListener('click', () => dialog.close());

// Delete Event
deleteButton.forEach(button => {
  button.addEventListener('click', () => {
    const id = button.dataset.id;
    deleteLink.href = 'delete-contact.php?id=' + id;
    dialogDelete.showModal();
  })
});
closeButtonDelete.addEventListener('click', () => dialogDelete.close());

// Close jika klik di luar form untuk menu Add
dialog.addEventListener('click', event => {
  const rect = dialog.getBoundingClientRect();
  const isInDialog =
    event.clientX >= rect.left &&
    event.clientX <= rect.right &&
    event.clientY >= rect.top &&
    event.clientY <= rect.bottom;

  if (!isInDialog) {
    dialog.close();
  }
});

// Close jika klik di luar form untuk menu Delete
dialogDelete.addEventListener('click', event => {
  const rect = dialogDelete.getBoundingClientRect();
  const isInDialog =
    event.clientX >= rect.left &&
    event.clientX <= rect.right &&
    event.clientY >= rect.top &&
    event.clientY <= rect.bottom;

  if (!isInDialog) {
    dialogDelete.close();
  }
});
