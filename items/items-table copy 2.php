<table id="item-table" class="table table-hover">
  <thead>
    <tr>
      <th scope="col">Item Name</th>
      <th scope="col">DLP No.</th>
      <th scope="col" class="text-center">Description</th>
      <th scope="col" class="text-center">Status</th>
      <th scope="col" class="text-center">Action</th>
    </tr>
  </thead>
  <tbody id="items_data">

  </tbody>
</table>

<script>
  fetch('api/select_items.php')
    .then(res => res.json())
    .then(data => {
      var text = "";
      data.forEach(item => {
        text += "<tr>";
        text += `<td>${item.item_name}</td>`
        text += `<td>${item.dlp_no}</td>`
        text += `<td>${item.description}</td>`
        text += `<td class="text-center">${item.status}</td>`
        text += `<td class="text-center">
                  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#itemViewModal" 
                    view-id="${item.id}" 
                    view-item-name="${item.item_name}"
                    view-dlp="${item.dlp_no}"
                    view-description="${item.description}"
                    view-status>
                    <span class="bi bi-eye"></span>
                  </button>
                  <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#itemUpdateModal" onclick="getTargetData(${item})">
                    <span class="bi bi-pencil-square"></span>
                  </button>
                  <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#itemDeleteModal" onclick="getTargetData(${item})">
                    <span class="bi bi-trash"></span>
                  </button>
                </td>`
        text += "</tr>";
      })
      document.getElementById('items_data').innerHTML = text;

      $('item_table').Datatable({
        "data": data,
        "columns": [{
            'data': 'id'
          },
          {
            'data': 'item_name'
          },
          {
            'data': 'dlp_no'
          },
          {
            'data': 'description'
          },
          {
            'data': 'status'
          }
        ]
      })
    })
    .catch(err => console.error(err))
</script>