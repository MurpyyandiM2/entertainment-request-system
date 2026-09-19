@extends('emails.layout')

@section('title', 'Approval Required - Hotel Gran Mahakam')
@section('header_subtitle', 'Entertainment Request System')

@section('content')
@php
    $rawName = $targetName ?? 'Financial Controller';
    $gender = strtolower($targetGender ?? 'male');
    $isFemale = ($gender === 'female' || $gender === 'wanita' || $gender === 'perempuan') || preg_match('/(ibu|bu|mrs|ms|miss|female|wanita)/i', $rawName);
    $prefix = $isFemale ? 'Ms.' : 'Mr.';
    $cleanName = preg_replace('/^(Mr\.|Mrs\.|Ms\.|Bpk\.|Bpk|Pak\.|Pak|Ibu\.|Ibu|Bu\.)\s+/i', '', $rawName);
@endphp

    <p style="font-size: 14px; color: #334155; line-height: 1.6; margin-bottom: 24px;">
        Dear {{ $prefix }} <strong>{{ $cleanName }}</strong> ({{ $targetRole }}),<br>
        We kindly request your approval for Document No. <strong>{{ $requestItem->request_no }}</strong>, submitted by <strong>{{ $requestItem->user ? $requestItem->user->name : ($requestItem->entertainer ?: 'Staff') }}</strong>, which has been {{ $actionMessage }} with the following details:
    </p>

    <!-- Data Card Grid -->
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 16px; margin-bottom: 24px;">
        <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="width: 100%; border-collapse: collapse;">
            <tr>
                <td width="50%" style="padding: 8px 10px; vertical-align: top; width: 50%;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Document No.</span>
                    <span style="font-size: 14px; color: #0f172a; font-weight: 700; word-break: break-word;">{{ $requestItem->request_no }}</span>
                </td>
                <td width="50%" style="padding: 8px 10px; vertical-align: top; width: 50%;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Request Date</span>
                    <span style="font-size: 14px; color: #0f172a; font-weight: 600; word-break: break-word;">{{ \Carbon\Carbon::parse($requestItem->request_date)->format('d F Y') }}</span>
                </td>
            </tr>
            <tr>
                <td width="50%" style="padding: 8px 10px; vertical-align: top; width: 50%;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Company / Client</span>
                    <span style="font-size: 14px; color: #0f172a; font-weight: 600; word-break: break-word;">{{ $requestItem->company ?: '-' }}</span>
                </td>
                <td width="50%" style="padding: 8px 10px; vertical-align: top; width: 50%;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Guest Name</span>
                    <span style="font-size: 14px; color: #0f172a; font-weight: 600; word-break: break-word;">{{ $requestItem->guest_name }}</span>
                </td>
            </tr>
            <tr>
                <td width="50%" style="padding: 8px 10px; vertical-align: top; width: 50%;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Department</span>
                    <span style="font-size: 14px; color: #0f172a; font-weight: 600; word-break: break-word;">{{ $requestItem->department }}</span>
                </td>
                <td width="50%" style="padding: 8px 10px; vertical-align: top; width: 50%;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Entertainer</span>
                    <span style="font-size: 14px; color: #0f172a; font-weight: 600; word-break: break-word;">{{ $requestItem->entertainer ?: '-' }}</span>
                </td>
            </tr>
            @if(!empty($requestItem->items_order))
            <tr>
                <td colspan="2" style="padding: 12px 10px 4px 10px;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Items Order</span>
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; font-size: 13px; color: #1e293b; margin-top: 4px; white-space: pre-line; line-height: 1.5; font-weight: 500;">{{ $requestItem->items_order }}</div>
                </td>
            </tr>
            @endif
            @if(!empty($requestItem->purpose))
            <tr>
                <td colspan="2" style="padding: 12px 10px 4px 10px;">
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; display: block; margin-bottom: 3px;">Purpose</span>
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; font-size: 13px; color: #1e293b; margin-top: 4px; white-space: pre-line; line-height: 1.5; font-weight: 500;">{{ $requestItem->purpose }}</div>
                </td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Call To Action -->
    <div style="text-align: center; margin: 28px 0 14px;">
        <a href="{{ route('entertainment.show', $requestItem->id) }}" style="display: inline-block; background-color: #0f172a; color: #ffffff !important; text-decoration: none; padding: 14px 32px; border-radius: 6px; font-weight: 600; font-size: 14px; border: 1px solid #1e293b;">
            Process Approval &rarr;
        </a>
    </div>
@endsection
