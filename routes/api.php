<?php

use App\Http\Controllers\Api\AffiliateProgramController;
use App\Http\Controllers\Api\BadgeController;
use App\Http\Controllers\Api\BonusBadgeController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\BannerPositionController;
use App\Http\Controllers\Api\BlacklistingReasonController;
use App\Http\Controllers\Api\BonusController;
use App\Http\Controllers\Api\BonusTypeController;
use App\Http\Controllers\Api\CasinoController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContraController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\DiagramPartController;
use App\Http\Controllers\Api\FooterBlockController;
use App\Http\Controllers\Api\FooterBlockTypeController;
use App\Http\Controllers\Api\FrequentlyAskedQuestionController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\GameTypeController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\OwnerController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\PaymentSystemController;
use App\Http\Controllers\Api\PlatformController;
use App\Http\Controllers\Api\ProController;
use App\Http\Controllers\Api\ProviderController;
use App\Http\Controllers\Api\SocialLinkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'casinos'], function () {
    Route::get('/', [CasinoController::class, 'index']);
    Route::get('/deposit-withdrawal-ranges', [CasinoController::class, 'depositWithdrawalRanges']);
    Route::get('/{casino}', [CasinoController::class, 'show']);
});

Route::group(['prefix' => 'bonuses'], function () {
    Route::get('/', [BonusController::class, 'index']);
    Route::get('/{bonus}', [BonusController::class, 'show']);
    Route::post('/{bonus}/like', [BonusController::class, 'like']);
});

Route::group(['prefix' => 'affiliate-programs'], function () {
    Route::get('/', [AffiliateProgramController::class, 'index']);
    Route::get('/{affiliateProgram}', [AffiliateProgramController::class, 'show']);
});

Route::group(['prefix' => 'blacklisting-reasons'], function () {
    Route::get('/', [BlacklistingReasonController::class, 'index']);
    Route::get('/{blacklistingReason}', [BlacklistingReasonController::class, 'show']);
});

Route::group(['prefix' => 'footer-block-types'], function () {
    Route::get('/', [FooterBlockTypeController::class, 'index']);
    Route::get('/{footerBlockType}', [FooterBlockTypeController::class, 'show']);
});

Route::group(['prefix' => 'footer-blocks'], function () {
    Route::get('/', [FooterBlockController::class, 'index']);
    Route::get('/{footerBlock}', [FooterBlockController::class, 'show']);
});

Route::group(['prefix' => 'diagram-parts'], function () {
    Route::get('/', [DiagramPartController::class, 'index']);
});

Route::group(['prefix' => 'devices'], function () {
    Route::get('/', [DeviceController::class, 'index']);
    Route::get('/{device}', [DeviceController::class, 'show']);
});

Route::group(['prefix' => 'platforms'], function () {
    Route::get('/', [PlatformController::class, 'index']);
    Route::get('/{platform}', [PlatformController::class, 'show']);
});

Route::group(['prefix' => 'games'], function () {
    Route::get('/', [GameController::class, 'index']);
    Route::get('/{game}', [GameController::class, 'show']);
});

Route::group(['prefix' => 'payment-systems'], function () {
    Route::get('/', [PaymentSystemController::class, 'index']);
    Route::get('/{paymentSystem}', [PaymentSystemController::class, 'show']);
});

Route::group(['prefix' => 'providers'], function () {
    Route::get('/', [ProviderController::class, 'index']);
    Route::get('/{provider}', [ProviderController::class, 'show']);
});

Route::group(['prefix' => 'frequently-asked-questions'], function () {
    Route::get('/', [FrequentlyAskedQuestionController::class, 'index']);
    Route::post('/', [FrequentlyAskedQuestionController::class, 'store']);
    Route::get('/{frequentlyAskedQuestion}', [FrequentlyAskedQuestionController::class, 'show']);
    Route::put('/{frequentlyAskedQuestion}', [FrequentlyAskedQuestionController::class, 'update']);
    Route::delete('/{frequentlyAskedQuestion}', [FrequentlyAskedQuestionController::class, 'destroy']);
});

Route::group(['prefix' => 'social-links'], function () {
    Route::get('/', [SocialLinkController::class, 'index']);
});

Route::group(['prefix' => 'banner'], function () {
    Route::get('/{positionSlug}', [BannerController::class, 'show']);
});

Route::group(['prefix' => 'banner-positions'], function () {
    Route::get('/', [BannerPositionController::class, 'index']);
});

Route::group(['prefix' => 'categories'], function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/', [CategoryController::class, 'store']);
    Route::get('/{category}', [CategoryController::class, 'show']);
    Route::put('/{category}', [CategoryController::class, 'update']);
    Route::delete('/{category}', [CategoryController::class, 'destroy']);
});

Route::group(['prefix' => 'badges'], function () {
    Route::get('/', [BadgeController::class, 'index']);
    Route::get('/{badge}', [BadgeController::class, 'show']);
});

Route::group(['prefix' => 'bonus-badges'], function () {
    Route::get('/', [BonusBadgeController::class, 'index']);
    Route::get('/{bonus_badge}', [BonusBadgeController::class, 'show']);
});

Route::group(['prefix' => 'pages'], function () {
    Route::get('/', [PageController::class, 'index']);
    Route::get('/{page}', [PageController::class, 'show']);
    Route::get('/slug/{slug}', [PageController::class, 'showBySlug']);
});

Route::group(['prefix' => 'bonus-types'], function () {
    Route::get('/', [BonusTypeController::class, 'index']);
    Route::get('/{bonusType}', [BonusTypeController::class, 'show']);
});

Route::group(['prefix' => 'game-types'], function () {
    Route::get('/', [GameTypeController::class, 'index']);
    Route::get('/{gameType}', [GameTypeController::class, 'show']);
});

Route::group(['prefix' => 'currencies'], function () {
    Route::get('/', [CurrencyController::class, 'index']);
    Route::get('/{currency}', [CurrencyController::class, 'show']);
});

Route::group(['prefix' => 'pros'], function () {
    Route::get('/', [ProController::class, 'index']);
    Route::get('/{pro}', [ProController::class, 'show']);
});

Route::group(['prefix' => 'contras'], function () {
    Route::get('/', [ContraController::class, 'index']);
    Route::get('/{contra}', [ContraController::class, 'show']);
});

Route::group(['prefix' => 'owners'], function () {
    Route::get('/', [OwnerController::class, 'index']);
    Route::get('/{owner}', [OwnerController::class, 'show']);
});

Route::group(['prefix' => 'languages'], function () {
    Route::get('/', [LanguageController::class, 'index']);
    Route::get('/{language}', [LanguageController::class, 'show']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
