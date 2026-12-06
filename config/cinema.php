<?php

return [
    // >>> SỬA thông tin ngân hàng của bạn ở đây <<<
    // id: mã ngân hàng theo VietQR (MB, VCB, TCB, ACB, BIDV, VPB, TPB, CTG, STB...)
    'bank' => [
        'id' => 'MB',
        'name' => 'MB Bank',
        'account_no' => '0123456789',
        'account_name' => 'NGUYEN VAN A',
    ],

    // Thanh toán tại quầy: phải trả tiền trước giờ chiếu bao nhiêu phút
    'counter_deadline_minutes' => 30,

    // Thời gian giữ ghế cho đơn CHƯA THANH TOÁN, quá hạn thì ghế được trả lại
    'hold_minutes' => 15,           // chưa chọn phương thức thanh toán
    'transfer_hold_minutes' => 60,  // đã chọn chuyển khoản, chờ admin xác nhận
    // Chọn "thanh toán tại quầy": giữ đến (giờ chiếu - counter_deadline_minutes), tối thiểu bằng hold_minutes
];
