
<?php

$vendorNamesSql = 'SELECT vendorID, fullName FROM vendor';

$vendorNamesStatement = $conn->prepare($vendorNamesSql);

$vendorNamesStatement->execute();

while ($row = $vendorNamesStatement->fetch(PDO::FETCH_ASSOC)) {

    $vendorID = (int)$row['vendorID'];

    $vendorName = htmlspecialchars(
        $row['fullName'],
        ENT_QUOTES,
        'UTF-8'
    );

    echo '<option value="' . $vendorName . '"
          data-vendor-id="' . $vendorID . '">'
          . $vendorName .
          '</option>';
}

$vendorNamesStatement->closeCursor();

?>
