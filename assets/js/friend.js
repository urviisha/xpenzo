function editFriend(id, email) {
    document.getElementById('editFormBox').style.display = 'block';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_email').value = email;
    window.scrollTo({ top: document.getElementById('editFormBox').offsetTop, behavior: 'smooth' });
}
function cancelEdit() {
    document.getElementById('editFormBox').style.display = 'none';
}