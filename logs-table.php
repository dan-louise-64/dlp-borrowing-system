<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">Item Name</th>
      <th scope="col">DLP No.</th>
      <th scope="col" class="text-center">Description</th>
      <th scope="col" class="text-center">Status</th>
      <th scope="col" class="text-center">Action</th>
    </tr>
  </thead>
  <tbody id="items_data"></tbody>
</table>

<script>
  fetch("api/select_items.php")
    .then((res) => res.json())
    .then((data) => {
      var text = "";
      data.forEach((item) => {
        text += "<tr>";
        text += `<td>${item.item_name}</td>`;
        text += `<td>${item.dlp_no}</td>`;
        text += `<td>${item.description}</td>`;
        text += `<td>${item.status}</td>`;
        text += "</tr>";
      });
      $("#items_data").html(text);
      console.log(text);
    })
    .catch((err) => console.error(err));
</script>
