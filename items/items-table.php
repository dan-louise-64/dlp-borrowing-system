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
      $('#items_table').DataTable({
        data: data,
        columns: [{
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
            'data': 'item_name'
          }
        ]
      });
      console.log(data)

    })
    .catch(err => console.error(err))
</script>