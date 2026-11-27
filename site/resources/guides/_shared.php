<?php

// Facts shared by the guides. Everything here must be listed in FACTS.md.

$moeList = [
    ['Jilin University', 100], ['China Medical University', 50], ['Dalian Medical University', 120], ['Capital Medical University', 70],
    ['Tianjin Medical University', 100], ['Shandong University', 80], ['Fudan University', 40], ['Xinjiang Medical University', 60],
    ['Nanjing Medical University', 60], ['Jiangsu University', 70], ['Wenzhou Medical University (incl. overseas campus)', 120],
    ['Zhejiang University', 180], ['Wuhan University', 50], ['Huazhong University of Science and Technology', 80],
    ["Xi'an Jiaotong University", 120], ['Southern Medical University', 100], ['Jinan University', 30], ['Guangxi Medical University', 60],
    ['Sichuan University', 70], ['Chongqing Medical University', 100], ['Harbin Medical University', 60], ['Beihua University', 20],
    ['Jinzhou Medical University', 40], ['Qingdao University', 30], ['Hebei Medical University', 40], ['Ningxia Medical University', 100],
    ['Tongji University', 40], ['Shihezi University', 120], ['Southeast University', 30], ['Yangzhou University', 30],
    ['Nantong University', 30], ['Soochow University', 30], ['Ningbo University', 50], ['Fujian Medical University', 60],
    ['Anhui Medical University', 80], ['Xuzhou Medical University', 40], ['Zhengzhou University', 40], ['Guangzhou Medical University', 80],
    ['Shantou University', 20], ['Kunming Medical University', 70], ['Southwest Medical University', 40], ['Xiamen University', 50],
    ['Shanghai Jiao Tong University', 30],
];
$moeRows = [];
foreach ($moeList as $i => [$name, $seats]) {
    $moeRows[] = [(string) ($i + 1), $name, (string) $seats];
}
$moeRows[] = ['', 'Total', '2,790'];

return [
    'moeRows' => $moeRows,
    'fees' => [
        'caption' => 'MBBS fees at Jilin University',
        'head' => ['Item', 'Amount'],
        'rows' => [
            ['Tuition fee', '¥36,000 per year'],
            ['Application fee (non-refundable once processed)', '¥600'],
            ['Hostel', '¥25–35 per day (room upgrades extra)'],
            ['Not covered', 'Books, stationery, dormitory deposit, airfare, personal expenses'],
        ],
    ],
    'requirements' => [
        'Completed or completing Grade 12 (or equivalent)',
        'TOEFL iBT 70 or above (each section at least 15) or IELTS 6.0 or above (each band at least 5.0)',
        '70 (or grade C) or above in mathematics, physics, chemistry and biology',
        'An interview by the medical faculty',
        'Valid passport',
    ],
    'documents' => [
        'Online application form',
        'Grade 12 certificate and transcript',
        'Recent passport-size photograph (white background)',
        'Passport copy valid for at least 18 months',
        'Proof of financial capability',
        'Physical examination report (Foreigner Physical Examination Form)',
        'English test result (IELTS or TOEFL)',
        'Police clearance certificate',
    ],
];
