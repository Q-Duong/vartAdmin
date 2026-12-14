<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invitation Letter</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">
</head>

<body
    style="font-family: SF Pro Display, SF Pro Icons, Helvetica Neue, Helvetica, Arial, sans-serif; width: 100%; height: 100%; background: #f5f5f7;margin: 0;">
    <div style="margin: 0 auto; width: 600px; padding: 40px 0">
        <a href="https://vart.vn/"
            style="display: flex; margin: 0 auto; width: 112px; text-decoration: none; color: #601e89;">
            <img src="https://images.vart.vn/gmail/nvart-logo.png" style="height: 50px; width: 56px;">
            <h4 style="text-align: left; text-transform: uppercase; font-size: 14px; margin-left: 10px;">
                NVART
            </h4>
        </a>
    </div>
    <div
        style="background: #ffffff;border-radius: 20px;padding: 20px;  width: 700px; margin: 0 auto; position: relative;">
        <div style="display: flex; align-items: center;">
            <img src="https://images.vart.vn/gmail/nvart-logo.png" style="height: 50px; width: 56px;">
            <h4 style="text-align: left; text-transform: uppercase; font-size: 14px; margin-left: 10px;">
                CHI HỘI KỸ THUẬT ĐIỆN QUANG VÀ Y HỌC HẠT NHÂN KHU VỰC PHÍA BẮC
            </h4>
        </div>

        <div>
            <h3 style="text-align: center; color: #601e89;">
                THƯ MỜI THAM GIA BÁO CÁO
            </h3>
        </div>
        <div style="width: 86%; margin: 50px auto;">
            <div style="margin: 0 0 20px 30px;">
                Kính gửi<b> {{ $title == 0 ? 'Ông' : 'Bà' }} <span>{{ $name }}</span></b>,
            </div>
            <div>
                <div style="margin-bottom: 25px; text-align: justify;">
                    <span style="margin-left: 30px;">Chi hội Kỹ Thuật Điện Quang và Y Học Hạt Nhân khu vực phía Bắc trân
                        trọng
                        cảm ơn {{ $title == 0 ? 'Ông' : 'Bà' }} {{ $name }} đã quan tâm và đăng ký bài báo cáo
                        tham dự.
                        <div style="text-align: center;">
                            <br><b>"{{ $conference_title }}"</b>
                        </div>
                        <div style="margin-top: 25px;">Chúng tôi xin thông báo:</div>
                        <div style="margin-top: 15px; text-align: center; color: #27c24c;"><b>BÀI BÁO CÁO ĐÃ ĐƯỢC PHÊ
                                DUYỆT</b></div>
                </div>
                @if ($suggestedAddition)
                    <div style="margin-bottom: 15px;">
                        <div style="margin-bottom: 15px;"><b>Ban chuyên môn xin gửi tới quý báo cáo viên nội dung góp
                                ý/nhận xét như sau:
                        </div>
                        <div
                            style="margin-bottom: 15px; background: #f5f5f7; border-radius: 18px; border: 1px solid rgba(0, 0, 0, 0.16); padding: 20px;">
                            {{ $suggestedAddition }}</div>
                    </div>
                @endif

                <div style="margin-bottom: 15px;">Báo cáo viên vui lòng gửi bài báo cáo hoàn chỉnh trước ngày
                    15/11/{{ \Carbon\Carbon::now()->year }} qua <a href="https://forms.gle/tQ7TocMSGA8PBu3W9"
                        target="_blank">
                        <b>Link</b></a></div>
                <div>
                    <div style="margin-bottom: 15px;"><b>Lưu ý:</b></div>
                    <div style="margin-left: 30px;">
                        <div style="margin-bottom: 15px;">1. Chuẩn bị bài thuyết trình PowerPoint & Lý lịch khoa học
                            theo mẫu Template của Ban Tổ chức, link tải mẫu: <a
                                href="https://drive.google.com/drive/folders/1ZCPj8hF8yaHEayPvXTHLUleg-G6OFmge?usp=sharing"
                                target="_blank"><b>Link</b></a>
                        </div>

                        <div style="margin-bottom: 15px;">2. Bài báo cáo hoàn chỉnh gồm 02 file:
                            <div style="margin-left: 15px;">
                                <p>&nbsp;•&nbsp; 01 PowerPoint thuyết trình hoặc 01 file Poster</p>
                                <p>&nbsp;•&nbsp; 01 Bản Lý lịch khoa học của Báo cáo viên</p>
                            </div>
                        </div>

                        <div style="margin-bottom: 15px;">3. Vui lòng đặt tên file theo cú pháp:
                            <div style="margin-left: 15px;">
                                <p>&nbsp;•&nbsp; <b>Lĩnh vực + Tên bài báo cáo + Tên Báo cáo viên</b></p>
                                <div style="margin-top: -10px; margin-left: 20px;"><i>(Ví dụ: MRI - Kỹ thuật chụp MRI -
                                        Nguyễn Văn A)</i></div>
                            </div>
                        </div>

                        <div style="margin-bottom: 15px;">4. Để cập nhật thông tin và quyền lợi dành riêng cho Báo cáo
                            viên, vui lòng tham gia nhóm Zalo Báo cáo viên: <a
                                href="https://zalo.me/g/yj1zn6j3krdo0kdywc8o " target="_blank"><b>Link</b></a>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 15px;; margin-bottom: 25px;">
                    <b>Thông tin liên hệ:</b>
                    <div style="margin-left: 15px;">
                        <p>&nbsp;•&nbsp; Thư ký: <b>CN. Phan Văn Thường</b> – SĐT: <b>0349 510 177</b>
                        </p>
                    </div>
                </div>
                <div style="margin-bottom: 25px; text-align: justify;">
                    Ban tổ chức trân trọng cảm ơn sự quan tâm và đóng góp quý báu của quý báo cáo viên cho thành công
                    của hội nghị.
                </div>
                <div style="margin-left: 50%;">
                    <div style="text-align: center;"><strong>TM. BAN THƯỜNG VỤ CHI HỘI</strong></div>
                    <div style="text-align: center;"><strong>CHỦ TỊCH</strong></div>
                    <img src="https://images.vart.vn/gmail/sign-nvart.png"
                        style="height: 70px; width: 150px; margin-left: 70px">
                    <div style="text-align: center;"><strong>Ths. Phạm Nhật Yên</strong></div>
                </div>
            </div>
        </div>
    </div>
    <div style="margin: 0 auto; width: 600px; padding: 40px 0">
        <div style="display: flex; margin: 0 auto; width: 244px; font-size: 13px">
            <a href="https://vart.vn/vart" style="color: #601e89;">VART</a>&nbsp;•&nbsp;
            <a href="https://vart.vn/hart" style="color: #601e89;">HART</a>&nbsp;•&nbsp;
            <a href="https://vart.vn/conference" style="color: #601e89;">Conference</a>&nbsp;•&nbsp;
            <a href="https://vart.vn/forum" style="color: #601e89;">Forum</a>&nbsp;•&nbsp;
            <a href="https://vart.vn/blog" style="color: #601e89;">Blog</a>
        </div>
        <div style="text-align: center; margin-top: 25px ; font-size: 13px">Bản quyền © Vart.
            {{ \Carbon\Carbon::now()->year }} Bảo lưu mọi quyền.</div>
        <div style="text-align: center; margin-top: 5px ; font-size: 13px">Bệnh viện Bạch Mai Hà Nội, 78 Đường Giải
            Phóng,
            Phường Phương Mai, Quận Đống Đa, Hà Nội.</div>
    </div>
</body>

</html>
