<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Exports\ExcelExportVNReport;
use App\Exports\ExcelExportENReport;
use App\Exports\ExcelExportVnRegister;
use App\Exports\ExcelExportEnRegister;
use App\Exports\ExcelExportVipRegister;
use App\Mail\CertificateMail;
use App\Mail\RegisterMail;
use App\Models\EnRegister;
use App\Models\Payment;
use App\Models\Register;
use App\Mail\ReportMail;
use App\Models\Conference;
use App\Models\EnReport;
use App\Models\InvitationTemplates;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Blade;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function export(Request $request)
    {
        switch ($request->export_type) {
            case ('vnrp'):
                return Excel::download(new ExcelExportVNReport($request->conference_id), 'ReportVN.xlsx');
                break;
            case ('enrp'):
                return Excel::download(new ExcelExportENReport($request->conference_id), 'ReportEN.xlsx');
                break;
            case ('vnrt'):
                return Excel::download(new ExcelExportVnRegister($request->conference_id), 'RegisterVN.xlsx');
                break;
            case ('enrt'):
                return Excel::download(new ExcelExportEnRegister($request->conference_id), 'RegisterEN.xlsx');
                break;
            case ('viprt'):
                return Excel::download(new ExcelExportVipRegister($request->conference_id), 'RegisterVip.xlsx');
                break;
            default:
                return Redirect::back();
        }
    }

    public function createInvoice($id)
    {
        $register = Register::with([
            'fees' => function ($query) {
                $query->select('conference_fees.id', 'conference_fee_title');
            },
            'payment' => function ($query) {
                $query->select('payments.id', 'payment_price');
            },
            'member' => function ($query) {
                $query->select('members.id', 'member_full_name', 'member_work_unit', 'member_phone', 'member_full_address');
            },
            'conference' => function ($query) {
                $query->select('conferences.id', 'conference_title', 'conference_type_id');
            },
            'conference.conferenceType' => function ($query) {
                $query->select('conference_types.id', 'conference_type_name');
            }
        ])
            ->firstWhere('id', $id);

        if ($register->conference?->conference_type_id == 3) {
            $imgLogo = ['hart' => parserImgPdf(choseLogoByConferenceType(2)), 'hrtta' => parserImgPdf(choseLogoByConferenceType(3))];
            $imgSignature = parserImgPdf(choseSignatureByConferenceType(2));
        } elseif ($register->conference?->conference_type_id == 4) {
            $imgLogo = parserImgPdf(choseLogoByConferenceType(1));
            $imgSignature = parserImgPdf(choseSignatureByConferenceType(1));
        } else {
            $imgLogo = parserImgPdf(choseLogoByConferenceType($register->conference?->conference_type_id));
            $imgSignature = parserImgPdf(choseSignatureByConferenceType($register->conference?->conference_type_id));
        }

        $pdf = Pdf::setOptions(['isHtml5ParserEnabled' => true, 'defaultFont' => 'sans-serif'])
            ->loadView('pdf.invoice.' . Str::lower($register->conference->conferenceType->conference_type_name), [
                'name' => Str::title($register->member?->member_full_name),
                'phone' => $register->member?->member_phone,
                'unit' => $register->member?->member_work_unit,
                'address' => $register->member?->member_full_address,
                'price' => number_format($register->payment?->payment_price, 0, ',', '.') . '₫',
                'conferenceTitle' => $register->conference?->conference_title,
                'conferenceFeeTitle' => $register->fees?->implode('conference_fee_title', ', '),
                "imgSignature" => $imgSignature,
                'imgLogo' => $imgLogo,
            ])->setPaper('a4', 'landscape');

        $filePath = storage_path('app/public/invoice/' . $register->register_code . '.pdf');
        $pdf->save($filePath);
    }

    public function createInvitation($id, $type)
    {
        if ($type == 'register') {
            $register = Register::with([
                'member' => function ($query) {
                    $query->select('members.id', 'member_degree', 'member_full_name', 'member_work_unit');
                },
                'conference' => function ($query) {
                    $query->select('conferences.id', 'conference_type_id');
                }
            ])
                ->firstWhere('id', $id);

            $invitation_template = InvitationTemplates::where('conference_id', $register->conference?->id)->where('type', 'vn_att')->first();
            $imgLogo = parserImgPdf(choseLogoByConferenceType($register->conference?->conference_type_id));
            if ($register->conference?->conference_type_id == 3) {
                $imgSign = ['hart' => parserImgPdf(choseSignatureByConferenceType(2)), 'hrtta' => parserImgPdf(choseSignatureByConferenceType(3))];
            } else {
                $imgSign = parserImgPdf(choseSignatureByConferenceType($register->conference?->conference_type_id));
            }
            $code = $register->register_code;
            $data = [
                "degree" => $register->member?->member_degree == '' ? 'Sinh Viên' : $register->member?->member_degree,
                'fullName' => Str::title($register->member?->member_full_name),
                'unit' => $register->member?->member_work_unit,
                'imgBackground' => parserImgPdf('defineTemplates/backGround/main.jpg'),
                'imgLogo' => $imgLogo,
                'imgSign' => $imgSign
            ];
        } else {
            $report = Report::with([
                'member' => function ($query) {
                    $query->select('members.id', 'member_degree', 'member_title', 'member_full_name', 'member_work_unit');
                },
                'conference' => function ($query) {
                    $query->select('conferences.id', 'conference_type_id');
                }
            ])
                ->firstWhere('id', $id);

            $templateType = $report->locale === 'en' ? 'en_vs' : 'vn_vs';
            $invitation_template = InvitationTemplates::where('conference_id', $report->conference?->id)->where('type', $templateType)->first();
            $imgLogo = parserImgPdf(choseLogoByConferenceType($report->conference?->conference_type_id));

            if ($report->conference?->conference_type_id == 3) {
                $imgSign = ['hart' => parserImgPdf(choseSignatureByConferenceType(2)), 'hrtta' => parserImgPdf(choseSignatureByConferenceType(3))];
            } else {
                $imgSign = parserImgPdf(choseSignatureByConferenceType($report->conference?->conference_type_id));
            }

            $data = [
                'fullName'      => Str::title($report->member?->member_full_name),
                'unit'          => $report->member?->member_work_unit,
                'imgBackground' => parserImgPdf('defineTemplates/backGround/main.jpg'),
                'imgLogo'       => $imgLogo,
                'imgSign'       => $imgSign,
            ];

            if ($report->locale === 'en') {
                $data['title'] = $report->member?->member_title;
            } else {
                $data['degree'] = $report->member?->member_degree ?: 'Sinh Viên';
            }

            $code = $report->report_code;
        }
        $template = Blade::render(
            $invitation_template->content,
            $data
        );
        $pdf = Pdf::setOptions(['isHtml5ParserEnabled' => true])->loadHTML($template);
        $filePath = storage_path('app/public/invitation/' . $code . '.pdf');
        $pdf->save($filePath);
    }

    /**
     * Tạo file PDF chứng nhận CME cho 1 đăng ký, trả về đường dẫn file.
     * Hội nghị NVART (type 4) dùng mẫu 2026 riêng; các loại khác giữ mẫu cũ.
     */
    public function createCertificate($register, $no, $conferenceTypeId = null)
    {
        $member = $register->member;
        $birthday = collect([$member->member_date, $member->member_month])
            ->map(fn ($v) => str_pad((string) $v, 2, '0', STR_PAD_LEFT))
            ->push($member->member_year)
            ->implode('/');
        $data = [
            'no' => $no,
            'name' => Str::upper($member->member_full_name),
            'birthday' => $birthday,
            'unit' => $member->member_work_unit,
        ];

        if ($conferenceTypeId == 4) {
            $view = 'pdf.certificate.nvart';
            $data['imgBackground'] = parserImgPdf('defineTemplates/backGround/certificate-nvart-2026.jpg');
        } else {
            $view = 'pdf.certificate.certificate';
            $data['imgBackground'] = parserImgPdf('defineTemplates/backGround/certificate-vart-2026.jpg');
        }

        // Lưu ngoài thư mục public: public_html/storage trỏ vào storage/app/public nên file ở đó ai cũng tải được
        $dir = storage_path('app/certificate');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filePath = $dir . '/' . $register->register_code . '.pdf';
        Pdf::setOptions(['isRemoteEnabled' => true, 'chroot' => base_path()])
            ->setPaper('a4')
            ->loadView($view, $data)
            ->save($filePath);

        return $filePath;
    }

    public function sendMailReply(Request $request, $id)
    {
        switch ($request->type) {
            case ('register'):
                $this->createInvoice($id);
                $this->createInvitation($id, 'register');
                $model = Register::with([
                    'fees' => function ($query) {
                        $query->select('conference_fees.id', 'conference_fee_title');
                    },
                    'payment' => function ($query) {
                        $query->select('payments.id', 'payment_status');
                    },
                    'member' => function ($query) {
                        $query->select('members.id', 'member_gender', 'member_full_name', 'member_email', 'member_full_address');
                    },
                    'conference' => function ($query) {
                        $query->select('conferences.id', 'conference_title', 'conference_title_en', 'child_conference', 'parent_title', 'conference_type_id'); // BẮT BUỘC: Khóa ngoại để nối sang bảng conference_types
                    },
                    'conference.conferenceType' => function ($query) {
                        $query->select('conference_types.id', 'conference_type_name');
                    }
                ])
                    ->firstWhere('id', $id);

                $model->payment->payment_status = 4;
                $model->payment->save();

                $conference_type = $model->conference->conferenceType->conference_type_name;
                $conference_title = $model->conference?->child_conference ? $model->conference?->parent_title : $model->conference?->conference_title;
                $conference_fee_title = $model->fees?->implode('conference_fee_title', ', ');
                $name = $model->member->member_full_name;
                $title = $model->member->member_gender;
                $code = $model->register_code;
                $type = mb_substr($model->register_code, 0, 2);


                Mail::to($model->member->member_email)->send(new RegisterMail($conference_type, $conference_title, $conference_fee_title, $name, $title, $code, $type, 'vn'));
                break;
            case ('report'):
                $this->createInvitation($id, 'report');
                $model = Report::with([
                    'member' => function ($query) {
                        $query->select('members.id', 'member_gender', 'member_title', 'member_full_name', 'member_email', 'member_full_address');
                    },
                    'conference' => function ($query) {
                        $query->select('conferences.id', 'conference_title', 'conference_title_en', 'child_conference', 'parent_title', 'conference_type_id');
                    },
                    'conference.conferenceType' => function ($query) {
                        $query->select('conference_types.id', 'conference_type_name');
                    }
                ])->firstWhere('id', $id);

                $model->report_status = 3;
                $model->save();

                $conference_type = $model->conference->conferenceType->conference_type_name;

                if ($model->locale == 'en') {
                    $conference_title = $model->conference?->conference_title_en;
                    $title = $model->member->member_title;
                } else {
                    $conference_title = $model->conference?->child_conference ? $model->conference?->parent_title : $model->conference?->conference_title;
                    $title = $model->member->member_gender;
                }

                $name = $model->member->member_full_name;
                $code = $model->report_code;
                $status = $model->report_status;
                $locale = $model->locale;
                Mail::to($model->member->member_email)->send(new ReportMail($conference_type, $conference_title, $name, $title, $code, null, null, $status, $locale));
                break;
        }
        return Redirect()->back()->with('success', __('alert.mail.successMessage'));
    }

    /**
     * Gửi chứng nhận CME bản mềm cho người đăng ký TRỰC TUYẾN + E-CME (trong nước).
     * - Chỉ gửi cho người đã có số chứng nhận (certificate_no) và chưa gửi (certificate_sent_at null).
     * - Mỗi lần bấm gửi tối đa CERTIFICATE_BATCH người để tránh timeout; bấm tiếp để gửi phần còn lại.
     * - Có test_email: chỉ gửi 1 bản mẫu tới email đó, không đánh dấu đã gửi.
     */
    const CERTIFICATE_BATCH = 10;

    public function sendCertificate(Request $request)
    {
        @set_time_limit(0);

        $conference = Conference::with('conferenceType')->findOrFail($request->conference_id);
        $conferenceType = $conference->conferenceType->conference_type_name;
        $conferenceTitle = $conference->child_conference ? $conference->parent_title : $conference->conference_title;

        // Chỉ người đăng ký TRỰC TUYẾN + E-CME (trực tiếp đã được in bản cứng)
        $eligible = fn () => Register::where('conference_id', $conference->id)
            ->where('locale', 'vn')
            ->where('register_cme_type', 'E_CME')
            ->whereHas('fees', fn ($q) => $q->where('conference_fee_title', 'Trực tuyến'));
        $baseQuery = fn () => $eligible()->with('member')->whereNotNull('certificate_no');

        $send = function ($register, $email) use ($conference, $conferenceType, $conferenceTitle) {
            $path = $this->createCertificate($register, $register->certificate_no, $conference->conference_type_id);
            Mail::to($email)->send(new CertificateMail(
                $conferenceType,
                $conferenceTitle,
                $register->member->member_full_name,
                $register->member->member_gender,
                $register->register_code,
                'vn',
                $path
            ));
        };

        // Gửi thử
        if ($request->filled('test_email')) {
            $request->validate(['test_email' => 'email']);
            $register = $baseQuery()->orderBy('id')->first();
            if (!$register) {
                return Redirect()->back()->with('error', 'Chưa có đăng ký E-CME nào được gán số chứng nhận.');
            }
            $send($register, $request->test_email);
            return Redirect()->back()->with('success', 'Đã gửi thử chứng nhận của ' . $register->register_code . ' tới ' . e($request->test_email));
        }

        $sent = 0;
        $errors = [];
        foreach ($baseQuery()->whereNull('certificate_sent_at')->orderBy('id')->limit(self::CERTIFICATE_BATCH)->get() as $register) {
            try {
                $send($register, $register->member->member_email);
                $register->certificate_sent_at = now();
                $register->save();
                $sent++;
            } catch (\Throwable $e) {
                report($e);
                $errors[] = $register->register_code . ': ' . Str::limit($e->getMessage(), 120);
            }
        }

        $remaining = $baseQuery()->whereNull('certificate_sent_at')->count();
        $missingNo = $eligible()->whereNull('certificate_no')->count();

        $message = $remaining
            ? "Đã gửi {$sent} chứng nhận. Còn {$remaining} người chưa gửi, bấm Sent Certificate để gửi tiếp."
            : "Đã gửi {$sent} chứng nhận. Đã gửi xong toàn bộ chứng nhận!";
        if ($missingNo) {
            $message .= " {$missingNo} người trực tuyến E-CME chưa có số chứng nhận (sẽ không được gửi).";
        }
        if ($errors) {
            return Redirect()->back()->with('error', $message . ' Lỗi: ' . e(implode('; ', $errors)));
        }
        return Redirect()->back()->with('success', $message);
    }
}
