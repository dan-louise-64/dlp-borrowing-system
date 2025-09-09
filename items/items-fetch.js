async function getData() {
  const items = await fetch('api/select_items.php')
  const data = items.json()

  var text = "";
  data.forEach(function(item) {
    text += "<tr>";
    text += `<td>${item.item_name}</td>`
    text += `<td>${item.dlp_no}</td>`
    text += `<td>${item.description}</td>`
    text += `<td class="text-center">${item.status}</td>`
    text += "</tr>";
  })
  document.getElementById('items_data').innerHTML = text;

  $('item-table').DataTable({
    "data": data,
    "columns": [
      {'data': 'id'},
      {'data': 'item_name'},
      {'data': 'dlp_no'},
      {'data': 'description'},
      {'data': 'item_name'}
  ]
  })



  console.log(text)
  console.log("AMOGUS")
}