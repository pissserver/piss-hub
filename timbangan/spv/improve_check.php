<?php
require_once __DIR__ . '/../ssp.class.customize.php';

function spvCheckTable()
{
    $dateNow = date('Y-m-d');
    $dateFrom = date('Y-m-d', strtotime('-15 day', strtotime($dateNow)));

    $sqlDetails = array(
        'user' => getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'root'),
        'pass' => getenv('DB_PASSWORD') ?: (getenv('DB_PASS') ?: ''),
        'db'   => getenv('DB_DATABASE') ?: (getenv('DB_NAME') ?: 'db_piss'),
        'host' => getenv('DB_HOST') ?: 'localhost'
    );

    $columns = array(
        array(
            'db' => 'a.weighing_id',
            'dt' => 0,
            'field' => 'weighing_id',
            'as' => 'weighing_id',
            'formatter' => function($d, $row) {
                return intval($row['rowNumber']);
            }
        ),
        array(
            'db' => 'a.weighing_id',
            'dt' => 1,
            'field' => 'weighing_id',
            'as' => 'weighing_id',
            'formatter' => function($d, $row) {
                return '<div style="background-color: green; color: #fff; padding: 3px; border-radius: 5px; margin: 5px auto; width: 110px;">TG'.$d.'</div>';
            }
        ),
        array('db' => 'a.nopol', 'dt' => 2, 'field' => 'nopol', 'as' => 'nopol'),
        array('db' => 'b.merchant_name', 'dt' => 3, 'field' => 'merchant_name', 'as' => 'merchant_name'),
        array(
            'db' => 'a.weight_in',
            'dt' => 4,
            'field' => 'weight_in',
            'as' => 'weight_in',
            'formatter' => function($d, $row) { return ($d !== null ? $d : 0).' Kg'; }
        ),
        array(
            'db' => 'a.weight_out',
            'dt' => 5,
            'field' => 'weight_out',
            'as' => 'weight_out',
            'formatter' => function($d, $row) { return ($d !== null ? $d : 0).' Kg'; }
        ),
        array(
            'db' => 'a.noncommodity',
            'dt' => 6,
            'field' => 'noncommodity',
            'as' => 'noncommodity',
            'formatter' => function($d, $row) { return ($d !== null ? $d : 0).' Kg'; }
        ),
        array(
            'db' => 'a.rafaksi',
            'dt' => 7,
            'field' => 'rafaksi',
            'as' => 'rafaksi',
            'formatter' => function($d, $row) { return ($d !== null ? $d : 0).' Kg'; }
        ),
        array(
            'db' => 'a.netto',
            'dt' => 8,
            'field' => 'netto',
            'as' => 'netto',
            'formatter' => function($d, $row) { return ($d !== null ? $d : 0).' Kg'; }
        ),
        array(
            'db' => 'CONCAT(a.weighing_sts, "<br>", "<div style=\'background-color: #428bca; color: #fff; padding: 3px; border-radius: 5px; margin: 0 auto; width: 125px; font-size: 11px;\'>", IFNULL(a.weighing_sts2, ""), "</div>")',
            'dt' => 9,
            'field' => 'weighing_sts',
            'as' => 'weighing_sts'
        ),
        array('db' => 'a.laborer_sts', 'dt' => 10, 'field' => 'laborer_sts', 'as' => 'laborer_sts'),
        array(
            'db' => 'CONCAT(TIME_FORMAT(a.time_in, "%H:%i"), "<br>", DATE_FORMAT(a.date_in, "%d %b %Y"))',
            'dt' => 11,
            'field' => 'time_in',
            'as' => 'time_in'
        ),
        array(
            'db' => 'a.p1',
            'dt' => 12,
            'field' => 'p1',
            'as' => 'p1',
            'formatter' => function($d, $row) {
                return $d !== null && $d !== '' ?
                    '<i class="fa fa-check text-success" style="font-size:23px"></i>' :
                    '<i class="fa fa-close text-danger" style="font-size:23px"></i>';
            }
        ),
        array(
            'db' => 'a.date_check',
            'dt' => 13,
            'field' => 'date_check',
            'as' => 'date_check',
            'formatter' => function($d, $row) {
                return $d !== null && $d !== '' ?
                    '<i class="fa fa-check text-success" style="font-size:23px"></i>' :
                    '<i class="fa fa-close text-danger" style="font-size:23px"></i>';
            }
        ),
        array(
            'db' => 'a.p2',
            'dt' => 14,
            'field' => 'p2',
            'as' => 'p2',
            'formatter' => function($d, $row) {
                return $d !== null && $d !== '' ?
                    '<i class="fa fa-check text-success" style="font-size:23px"></i>' :
                    '<i class="fa fa-close text-danger" style="font-size:23px"></i>';
            }
        ),
        array(
            'db' => 'a.weighing_id',
            'dt' => 15,
            'field' => 'weighing_id',
            'as' => 'weighing_id',
            'formatter' => function($d, $row) {
                return '<a href="check_edit.php?id='.$d.'" style="text-decoration:none;"><button class="btn btn-outline btn-block btn-primary btn-xs"><i class="fa fa-check-square-o fa-fw"></i> Check</button></a>';
            }
        )
    );

    $join = 'FROM weighing a LEFT JOIN merchant b ON a.merchant_id = b.merchant_id';
    $where = "(a.date_in BETWEEN '".$dateFrom."' AND '".$dateNow."') "
           . "AND a.weighing_sts IN ('Keluar','Batal','Lunas') "
           . "AND a.date_check IS NOT NULL";

    $result = SSP::complex($_GET, $sqlDetails, 'weighing', 'weighing_id', $columns, $join, $where);

    $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
    for ($i = 0; $i < count($result['data']); $i++) {
        $result['data'][$i][0] = $start + $i + 1;
    }

    header('Content-Type: application/json');
    echo json_encode($result);
}

spvCheckTable();
