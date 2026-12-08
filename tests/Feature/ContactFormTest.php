<?php

use App\Contact\Actions\ListContactPeople;
use App\Contact\Data\ContactMessage;
use App\Contact\Exceptions\ContactMessageNotSent;
use App\Contact\Mail\ContactMessageReceived;
use Carbon\CarbonImmutable;
use Dom\Element;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Made\CmsPackage\Content\Models\Page;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

beforeEach(function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/contact')->create(['title' => 'Contact']), [
        ['contact', ['ontvanger' => 'development']],
    ]);

    $this->strip = htmlOf($this->get('/contact')->getContent())->querySelector('.contact')?->getAttribute('data-cms-strip');
});

/**
 * What a visitor fills in on the contact form of the page /contact.
 *
 * @param  array<string, string>  $changes
 * @return array<string, string>
 */
function filledInForm(array $changes = []): array
{
    return [
        'strip' => test()->strip,
        'ontvanger' => 'development',
        'naam' => 'Sanne de Vries',
        'email' => 'sanne@bedrijf.nl',
        'bericht' => "Kunnen jullie onze site bouwen?\nGraag voor de zomer.",
        'website' => '',
        ...$changes,
    ];
}

test('the contact form posts to the site with its strip and a field only a bot fills in', function () {
    $form = htmlOf($this->get('/contact')->getContent())->querySelector('.contactform');

    expect($form->getAttribute('action'))->toBe(route('contact.send'))
        ->and($form->getAttribute('id'))->toBe('contact-'.$this->strip)
        ->and($form->querySelector('input[name="strip"]')->getAttribute('value'))->toBe($this->strip)
        ->and($form->querySelector('input[name="website"]')->getAttribute('tabindex'))->toBe('-1');
});

test('the message goes to the person the visitor chose, and an answer goes straight back to the visitor', function () {
    Mail::fake();

    $this->from('/contact')->post(route('contact.send'), filledInForm())
        ->assertSessionHasNoErrors()
        ->assertRedirect(url('/contact').'#contact-'.$this->strip);

    Mail::assertSentCount(1);
    Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail): bool => $mail->hasTo('menno@made-foryou.nl', 'Menno')
        && $mail->hasReplyTo('sanne@bedrijf.nl', 'Sanne de Vries')
        && $mail->hasSubject('Nieuw bericht van Sanne de Vries via de site')
        && $mail->contactMessage->page === url('/contact'));
});

test('after sending, the strip says who has the message instead of showing the form', function () {
    Mail::fake();

    $page = htmlOf($this->followingRedirects()->from('/contact')->post(route('contact.send'), filledInForm())->getContent());

    expect($page->querySelector('.contact form'))->toBeNull()
        ->and($page->querySelector('.contactform')->getAttribute('role'))->toBe('status')
        ->and(textsOf($page, '.contactform h3'))->toBe(['Je bericht is bij Menno.'])
        ->and(textsOf($page, '.contactform p:not(.lbl)'))->toBe(['Je krijgt zo snel mogelijk antwoord op sanne@bedrijf.nl.']);

    $again = htmlOf($this->get('/contact')->getContent());

    expect($again->querySelector('.contact form'))->not->toBeNull();
});

test('a message to the general address arrives at MADE as a whole', function () {
    Mail::fake();

    $page = htmlOf($this->followingRedirects()->from('/contact')
        ->post(route('contact.send'), filledInForm(['ontvanger' => ListContactPeople::GENERAL]))->getContent());

    Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail): bool => $mail->hasTo('info@made-foryou.nl'));

    expect(textsOf($page, '.contactform h3'))->toBe(['Je bericht is binnen.']);
});

test('the mail shows the message, who sent it, when and from which page, without running what the visitor typed', function () {
    $menno = ListContactPeople::make()->handle()[2];
    $mail = new ContactMessageReceived(new ContactMessage(
        recipient: 'development',
        name: 'Sanne <b>de Vries</b>',
        email: 'sanne@bedrijf.nl',
        message: "Kunnen jullie onze site bouwen?\n<script>alert(1)</script>",
        page: 'https://made-foryou.nl/diensten/webapplicatie',
        receivedAt: CarbonImmutable::parse('2026-12-08 14:05', 'Europe/Amsterdam'),
    ), $menno);

    $mail->assertSeeInHtml('Sanne <b>de Vries</b> stuurde je een bericht')
        ->assertSeeInHtml('8 december 2026 om 14:05')
        ->assertSeeInHtml('https://made-foryou.nl/diensten/webapplicatie')
        ->assertSeeInHtml('Kunnen jullie onze site bouwen?<br', false)
        ->assertDontSeeInHtml('<script>', false)
        ->assertDontSeeInHtml('<b>de Vries', false)
        ->assertSeeInText("Kunnen jullie onze site bouwen?\n<script>alert(1)</script>")
        ->assertSeeInText('Van: Sanne <b>de Vries</b>');
});

test('the form sends nothing and says what is missing, keeping what the visitor typed', function () {
    Mail::fake();

    $page = htmlOf($this->followingRedirects()->from('/contact')
        ->post(route('contact.send'), filledInForm(['naam' => '', 'email' => 'sanne@', 'bericht' => '']))->getContent());

    Mail::assertNothingSent();

    expect(textsOf($page, '.contactform [role="alert"]'))->toBe(['Bijna klaar. Nog 3 dingen om in te vullen.'])
        ->and(textsOf($page, '.contactform .veld-fout'))->toBe([
            'Vul je naam in.',
            'Vul een geldig e-mailadres in, zoals naam@bedrijf.nl.',
            'Schrijf kort waar we je mee kunnen helpen.',
        ])
        ->and($page->querySelector('.contactform input[name="email"]')->getAttribute('value'))->toBe('sanne@')
        ->and($page->querySelector('.contactform input[name="email"]')->getAttribute('aria-invalid'))->toBe('true')
        ->and($page->querySelector('.contactform input[name="ontvanger"][checked]')->getAttribute('value'))->toBe('development');
});

test('the form only mails the people on the site', function () {
    Mail::fake();

    $this->from('/contact')->post(route('contact.send'), filledInForm(['ontvanger' => 'iemand@elders.nl']))
        ->assertSessionHasErrors('ontvanger');

    Mail::assertNothingSent();
});

test('a form with the field only a bot fills in sends nothing', function () {
    Mail::fake();

    $this->from('/contact')->post(route('contact.send'), filledInForm(['website' => 'https://spam.example']))
        ->assertSessionHasErrors('formulier');

    Mail::assertNothingSent();
});

test('a visitor who sends too many messages has to wait', function () {
    Mail::fake();

    foreach (range(1, 10) as $message) {
        $this->from('/contact')->post(route('contact.send'), filledInForm())->assertSessionHasNoErrors();
    }

    $page = htmlOf($this->followingRedirects()->from('/contact')->post(route('contact.send'), filledInForm())->getContent());

    Mail::assertSentCount(10);

    expect(textsOf($page, '.contactform [role="alert"]'))->toBe([
        'Even wachten. Er kwamen net veel berichten binnen. Probeer het over een paar minuten opnieuw. Of mail ons direct op info@made-foryou.nl.',
    ]);
});

test('when the mail does not go out, the visitor keeps the message and can mail directly', function () {
    Exceptions::fake();
    Mail::extend('failing', fn (): AbstractTransport => new class extends AbstractTransport
    {
        protected function doSend(SentMessage $message): void
        {
            throw new TransportException('Postmark answered 500');
        }

        public function __toString(): string
        {
            return 'failing';
        }
    });
    config(['mail.mailers.failing' => ['transport' => 'failing'], 'mail.default' => 'failing']);

    $page = htmlOf($this->followingRedirects()->from('/contact')->post(route('contact.send'), filledInForm())->getContent());

    Exceptions::assertReported(ContactMessageNotSent::class);

    expect(textsOf($page, '.contactform [role="alert"]'))->toBe([
        'Versturen lukte niet. Probeer het zo nog eens. Of mail ons direct op info@made-foryou.nl.',
    ])
        ->and($page->querySelector('.contactform textarea[name="bericht"]')->textContent)->toBe("Kunnen jullie onze site bouwen?\nGraag voor de zomer.");
});

test('what a visitor typed in one contact form stays out of another on the same page', function () {
    Mail::fake();
    publishStrips(Page::factory()->published()->at('/twee-formulieren')->create(['title' => 'Twee formulieren']), [['contact'], ['contact']]);
    [$first, $second] = array_map(
        fn (Element $strip): string => $strip->getAttribute('data-cms-strip'),
        iterator_to_array(htmlOf($this->get('/twee-formulieren')->getContent())->querySelectorAll('.contact')),
    );

    $page = htmlOf($this->followingRedirects()->from('/twee-formulieren')
        ->post(route('contact.send'), filledInForm(['strip' => $first, 'naam' => '']))->getContent());

    expect(textsOf($page, "#contact-{$first} .veld-fout"))->toBe(['Vul je naam in.'])
        ->and(textsOf($page, "#contact-{$second} .veld-fout"))->toBe([])
        ->and($page->querySelector("#contact-{$second} input[name=\"email\"]")->getAttribute('value'))->toBe('');
});
