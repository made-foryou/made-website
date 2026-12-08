<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contact\Actions\SendContactMessage;
use App\Http\Requests\SendContactMessageRequest;
use App\Http\Responses\ContactFormResponse;
use Illuminate\Http\RedirectResponse;

final class SendContactMessageController extends Controller
{
    public function __invoke(SendContactMessageRequest $request): RedirectResponse
    {
        $recipient = SendContactMessage::make()->handle($request->contactMessage());

        return ContactFormResponse::sent($request, $recipient);
    }
}
