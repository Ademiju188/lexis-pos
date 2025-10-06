<?php require_once '../../../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php

include 'vendor/autoload.php';


if ($_FILES["import_excel"]["name"] != '') {
	$allowed_extension = array('xls', 'csv', 'xlsx');
	$file_array = explode(".", $_FILES["import_excel"]["name"]);
	$file_extension = end($file_array);

	if (in_array($file_extension, $allowed_extension)) {
		$file_name = time() . '.' . $file_extension;
		move_uploaded_file($_FILES['import_excel']['tmp_name'], $file_name);
		$file_type = \PhpOffice\PhpSpreadsheet\IOFactory::identify($file_name);
		$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($file_type);

		$spreadsheet = $reader->load($file_name);

		unlink($file_name);

		$data = $spreadsheet->getActiveSheet()->toArray();

		foreach ($data as $row) {
			$insert_data = array(
				'ID' => $row[0],
				'Category' => $row[1],
				'Sub_Category' => $row[2],
				'Item' => $row[3],
				'QTY' => $row[4],
				'Cost_Price' => $row[5],
				'Selling_Price' => $row[6],
				'Re_order_Level' => $row[7],
			);

			if ($insert_data['Category'] == 'Category') {
				continue;
			}

			$category = Category::find_by_name($insert_data['Category']);

			if (!$category) {
				$category = new Category;
				$category->name = $insert_data['Category'];
				$category->save();
			}

			if ($insert_data['Category'] == 'Category') {
				continue;
			}

			$category = Category::find_by_name($insert_data['Category']);

			$sub_category = SubCategory::find_by_name($insert_data['Sub_Category']);

			if (!$sub_category) {
				$sub_category = new SubCategory;
				$sub_category->name = $insert_data['Sub_Category'];
				$sub_category->cat_id = $category->id;
				$sub_category->save();
			}

			$category = Category::find_by_name($insert_data['Category']);
			$sub_category = SubCategory::find_by_name($insert_data['Sub_Category']);

			// print_r($insert_data);

			// die();

			if ($insert_data['Category'] == 'Category') {
				continue;
			}

			$find_by_idnumb = Store::find_by_idnumb($insert_data['ID']);

			if (!$find_by_idnumb) {

                $new_id_number = generate_id_number();

                    $sql = "INSERT INTO `store` (name,id_number,selling_price,cost_price,re_order,stock_in,cat_id,
subcat_id) VALUES( ";

				$sql .= "'" . Kwed::e($insert_data['Item']) . "', ";
				$sql .= "'" . Kwed::e($new_id_number) . "', ";
				$sql .= "'" . Kwed::e($insert_data['Selling_Price']) . "', ";
				$sql .= "'" . Kwed::e($insert_data['Cost_Price']) . "', ";
				$sql .= "'" . Kwed::e($insert_data['Re_order_Level']) . "', ";
				$sql .= "'" . Kwed::e($insert_data['QTY']) . "', ";
				$sql .= "'" . Kwed::e($category->id) . "', ";
				$sql .= "'" . Kwed::e($sub_category->id) . "' ";

				$sql .= " ) ";

				// print $sql;
				$db->query($sql);

			}

			if ($insert_data['Category'] == 'Category') {
				continue;
			}

			$store = Store::find_by_name($insert_data['Item']);

			$sql = "INSERT INTO store_inflow ( product_id , qty, user_id ,    date_only,   time_only  ) VALUES( ";
			$sql .= " '" . Kwed::e($new_id_number) . "', ";
			$sql .= " '" . Kwed::e($insert_data['QTY']) . "', ";
			$sql .= " '" . Kwed::e($logged_user->id) . "', ";
			$sql .= " '" . Kwed::e($date_only) . "', ";
			$sql .= " '" . Kwed::e($time_only) . "' ";
			$sql .= " ) ";

			$db->query($sql);
		}

		$message = '<div class="alert alert-success">Data Imported Successfully</div>';

	} else {
		$message = '<div class="alert alert-danger">Only .xls .csv or .xlsx file allowed</div>';
	}
} else {
	$message = '<div class="alert alert-danger">Please Select File</div>';
}

echo $message;

?>