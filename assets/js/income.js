function editIncome(id, source, amount, receivedBy, date) {
    document.getElementById('editFormBox').style.display = 'block';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_source').value = source;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_received_by').value = receivedBy;
    document.getElementById('edit_date').value = date;
    window.scrollTo({ top: document.getElementById('editFormBox').offsetTop, behavior: 'smooth' });
}

function cancelEdit() {
    document.getElementById('editFormBox').style.display = 'none';
}