function addLine() {
    var tabLines = document.getElementById("tabLines");
    var tabLinesRow = tabLines.insertRow(tabLines.rows.length - 1);
    var col1html = "<span class='btn btn-danger btn-sm' onclick='removeLine(this);'>X</span>";
    var col2html = "<input type='text' name='post_name[]' placeholder='Enter Post Name' required />";
    var col3html = "<input type='number' name='no_of_post[]' placeholder='Enter Number Of Post' required value='1' />";

    var col1 = tabLinesRow.insertCell(0);
    col1.innerHTML = col1html;
    var col2 = tabLinesRow.insertCell(1);
    col2.innerHTML = col2html;
    var col3 = tabLinesRow.insertCell(2);
    col3.innerHTML = col3html;
}

function removeLine(lineItem) {
    var row = lineItem.parentNode.parentNode;
    row.parentNode.removeChild(row);
}