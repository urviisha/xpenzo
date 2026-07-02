function editSettlement(id, email, amount) {
    document.getElementById('editBox').style.display = 'block';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_amount').value = amount;
    window.scrollTo({ top: document.getElementById('editBox').offsetTop, behavior: 'smooth' });
}
function cancelEdit() {
    document.getElementById('editBox').style.display = 'none';
}