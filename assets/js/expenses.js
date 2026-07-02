function editExpense(id, desc, amount, paidBy) {
    document.getElementById('editFormBox').style.display = 'block';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_desc').value = desc;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_paidBy').value = paidBy;
    window.scrollTo({ top: document.getElementById('editFormBox').offsetTop, behavior: 'smooth' });
}
function cancelEdit() {
    document.getElementById('editFormBox').style.display = 'none';
}