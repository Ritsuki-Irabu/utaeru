<?php

namespace App\Http\Controllers;

use App\Exports\MySongsExport;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MySongExportController extends Controller
{
    /**
     * CSV生成をMySongsExportに委ね、本人のお気に入りをダウンロード用に返す。
     *
     * @return StreamedResponse
     */
    public function __invoke(): StreamedResponse
    {
        $export = new MySongsExport(auth()->user());

        return response()->streamDownload(
            fn () => $export->stream(),
            $export->filename(),
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }
}
