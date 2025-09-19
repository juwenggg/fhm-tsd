<?php
session_start();
date_default_timezone_set("Asia/Manila");
include("../../../connection/connection.php");
include("../../include/function.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
	$user = cleanVariable($con, $_SESSION['id']);
	$today = date("Y-m-d H:i:s");
	$isvalid = 0;
	$process = cleanVariable($con, $_POST['process']);
	switch ($process) {
		case 1:
			$sql = "
					SELECT
						s.`so_number`,
						s.`so_date`,
						s.`cust_name`,
						s.`prject_name`,
						mt.`item_number`,
						mt.`Status_Start_Date`,
						i.`qty`,
						i.`prod_line`,
						i.`panel_desc`,
						cl.`category_name`,
						IFNULL(qa.qa_qty, 0) AS qa_qty_finished,
						mf.fpft_number,
						mf.fpft_date,
						IFNULL(mf.fpft_qty, 0) AS fpft_qty
					FROM
						merchandising_task mt
					LEFT JOIN department d
						ON mt.department_id = d.`Dept_id`
					LEFT JOIN so_number s
						ON mt.`so_number` = s.`so_number`
					LEFT JOIN item i
						ON mt.`so_number` = i.`so_number`
						AND mt.`item_number` = i.`item_number`
					LEFT JOIN category_lvl cl
						ON mt.`Category_Id` = cl.`categoryID`
					LEFT JOIN
						(SELECT
						mq.`so_number`,
						mq.`item_number`,
						SUM(mq.qty) AS qa_qty
						FROM
						mer_qa mq
						WHERE mq.qa_status = 'good'
						GROUP BY mq.`so_number`,
						mq.`item_number`) qa
						ON mt.`so_number` = qa.so_number
						AND mt.`item_number` = qa.item_number
					LEFT JOIN
						(SELECT
						mf.`so_number`,
						mf.`item_number`,
						mf.`fpft_status`,
						SUM(mf.qty) AS fpft_qty,
						mf.fpft_date,
						mf.fpft_number
						FROM
						mer_fpft mf
						GROUP BY mf.`so_number`,
						mf.`item_number`) mf
						ON mt.`so_number` = mf.so_number
						AND mt.`item_number` = mf.item_number
						WHERE mt.`Department_Id` = 4
						AND mt.`Status` = 'Completed' AND mf.`fpft_status` != 'completed'
							   ";
			$query = mysqli_query($con, $sql);
			$count = mysqli_num_rows($query);
			
			echo $count;
			break;
	}
}


/*OLD DATA*/

/*
SELECT
				s.`so_number`,
				s.`so_date`,
				s.`cust_name`,
				s.`prject_name`,
				mt.`item_number`,
				mt.`Status_Start_Date`,
				i.`qty`,
				i.`prod_line`,
				i.`panel_desc`,
				cl.`category_name`,
				IFNULL(qa.qa_qty, 0) AS qa_qty_finished,
				mf.fpft_number,
				mf.fpft_date,
				IFNULL(mf.fpft_qty, 0) AS fpft_qty
			FROM
				merchandising_task mt
			LEFT JOIN department d
				ON mt.department_id = d.`Dept_id`
			LEFT JOIN so_number s
				ON mt.`so_number` = s.`so_number`
			LEFT JOIN item i
				ON mt.`so_number` = i.`so_number`
				AND mt.`item_number` = i.`item_number`
			LEFT JOIN category_lvl cl
				ON mt.`Category_Id` = cl.`categoryID`
			LEFT JOIN
				(SELECT
				mq.`so_number`,
				mq.`item_number`,
				SUM(mq.qty) AS qa_qty
				FROM
				mer_qa mq
				WHERE mq.qa_status = 'good'
				GROUP BY mq.`so_number`,
				mq.`item_number`) qa
				ON mt.`so_number` = qa.so_number
				AND mt.`item_number` = qa.item_number
			LEFT JOIN
				(SELECT
				mf.`so_number`,
				mf.`item_number`,
				SUM(mf.qty) AS fpft_qty,
				mf.fpft_date,
				mf.fpft_number
				FROM
				mer_fpft mf
				GROUP BY mf.`so_number`,
				mf.`item_number`) mf
				ON mt.`so_number` = mf.so_number
				AND mt.`item_number` = mf.item_number
			WHERE mt.`Department_Id` = 5
			AND mt.`Status_Start_Date` != '0000-00-00'
			AND mt.`Status` != 'Completed'

*/