<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AudioController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ControlPanel\ControlPanelController;
use App\Http\Controllers\ControlPanel\DownloadDatabaseCsvController;
use App\Http\Controllers\ControlPanel\ExportDatabaseController;
use App\Http\Controllers\ControlPanel\ImportDatabaseController;
use App\Http\Controllers\CsvController;
use App\Http\Controllers\DownloadAudioController;
use App\Http\Controllers\DownloadImageController;
use App\Http\Controllers\DownloadPdfController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\GetSignedURLController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ImportTransactionController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PublishAboutController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\PublishPageController;
use App\Http\Controllers\ReuploadAudioController;
use App\Http\Controllers\ReuploadContactController;
use App\Http\Controllers\ReuploadImageController;
use App\Http\Controllers\ReuploadPdfController;
use App\Http\Controllers\SearchAudiosController;
use App\Http\Controllers\SearchAuthorsController;
use App\Http\Controllers\SearchCountriesController;
use App\Http\Controllers\SearchEditorsController;
use App\Http\Controllers\SearchImagesController;
use App\Http\Controllers\SearchJournalsController;
use App\Http\Controllers\SearchLocationsController;
use App\Http\Controllers\SearchPdfsController;
use App\Http\Controllers\SearchPublishersController;
use App\Http\Controllers\SearchConferencesController;
use App\Http\Controllers\SearchSourcesController;
use App\Http\Controllers\SearchStatesController;
use App\Http\Controllers\SearchTagsController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\SourceStatusController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UnpublishAboutController;
use App\Http\Controllers\UnpublishPageController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return Inertia::render('Home');
//})->name('home');
Route::get('/', HomeController::class)->name('home');
Route::controller(AboutController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
    Route::get('/about/create', 'create')->name('about.create');
    Route::post('/about', 'store')->name('about.store');
    Route::get('/about/{about}', 'show')->name('about.show');
    Route::get('/about/{about}/edit', 'edit')->name('about.edit');
    Route::patch('/about/{about}', 'update')->name('about.update');
});
Route::patch('/publish/about/{about}', PublishAboutController::class)->name('publish.about');
Route::patch('/unpublish/about/{about}', UnpublishAboutController::class)->name('unpublish.about');
Route::controller(PageController::class)->group(function () {
    Route::get('/pages', 'index')->name('pages.index');
    Route::get('/pages/create', 'create')->name('pages.create');
    Route::post('/pages', 'store')->name('pages.store');
    Route::get('/pages/{page}', 'show')->name('pages.show');
    Route::get('/pages/{page}/edit', 'edit')->name('pages.edit');
    Route::patch('/pages/{page}', 'update')->name('pages.update');
});
Route::controller(SourceController::class)->group(function () {
    Route::get('/sources', 'index')->name('sources.index');
    Route::get('/sources/{source}/edit', 'edit')->name('sources.edit');
    Route::patch('/sources/{source}', 'update')->name('sources.update');
});
Route::controller(AuthorController::class)->group(function () {
    Route::get('/authors', 'index')->name('authors.index');
    Route::get('/authors/{author}/edit', 'edit')->name('authors.edit');
    Route::patch('/authors/{author}', 'update')->name('authors.update');
});
Route::controller(ConferenceController::class)->group(function () {
    Route::get('/conferences', 'index')->name('conferences.index');
    Route::get('/conferences/{conference}/edit', 'edit')->name('conferences.edit');
    Route::patch('/conferences/{conference}', 'update')->name('conferences.update');
});
Route::controller(EditorController::class)->group(function () {
    Route::get('/editors', 'index')->name('editors.index');
    Route::get('/editors/{editor}/edit', 'edit')->name('editors.edit');
    Route::patch('/editors/{editor}', 'update')->name('editors.update');
});
Route::controller(JournalController::class)->group(function () {
    Route::get('/journals', 'index')->name('journals.index');
    Route::get('/journals/{journal}/edit', 'edit')->name('journals.edit');
    Route::patch('/journals/{journal}', 'update')->name('journals.update');
});
Route::controller(LocationController::class)->group(function () {
    Route::get('/locations', 'index')->name('locations.index');
    Route::get('/locations/{location}/edit', 'edit')->name('locations.edit');
    Route::patch('/locations/{location}', 'update')->name('locations.update');
});
Route::controller(PublisherController::class)->group(function () {
    Route::get('/publishers', 'index')->name('publishers.index');
    Route::get('/publishers/{publisher}/edit', 'edit')->name('publishers.edit');
    Route::patch('/publishers/{publisher}', 'update')->name('publishers.update');
});
Route::controller(TagController::class)->group(function () {
    Route::get('/tags', 'index')->name('tags.index');
    Route::get('/tags/create', 'create')->name('tags.create');
    Route::post('/tags', 'store')->name('tags.store');
    Route::get('/tags/{tag}/edit', 'edit')->name('tags.edit');
    Route::patch('/tags/{tag}', 'update')->name('tags.update');
});
Route::controller(SourceStatusController::class)->group(function () {
    Route::get('/source-statuses', 'index')->name('sourceStatuses.index');
});
Route::get('/control-panel', ControlPanelController::class)->name('control-panel');
Route::controller(AudioController::class)->group(function () {
    Route::get('/control-panel/audios', 'index')->name('audios.index');
    Route::get('/control-panel/audios/{audio}', 'edit')->name('audios.edit');
    Route::patch('/control-panel/audios/{audio}', 'update')->name('audios.update');
    Route::delete('/control-panel/audios/{audio}', 'destroy')->name('audios.delete');
});
Route::patch('/control-panel/reupload/audios/{audio}', ReuploadAudioController::class)->name('audios.reupload');
Route::controller(ImageController::class)->group(function () {
    Route::get('/control-panel/images', 'index')->name('images.index');
    Route::get('/control-panel/images/{image}', 'edit')->name('images.edit');
    Route::patch('/control-panel/images/{image}', 'update')->name('images.update');
    Route::delete('/control-panel/images/{image}', 'destroy')->name('images.delete');
});
Route::patch('/control-panel/reupload/images/{image}', ReuploadImageController::class)->name('images.reupload');
Route::controller(PdfController::class)->group(function () {
    Route::get('/control-panel/pdfs', 'index')->name('pdfs.index');
    Route::get('/control-panel/pdfs/{pdf}', 'edit')->name('pdfs.edit');
    Route::patch('/control-panel/pdfs/{pdf}', 'update')->name('pdfs.update');
    Route::delete('/control-panel/pdfs/{pdf}', 'destroy')->name('pdfs.delete');
});
Route::patch('/control-panel/reupload/pdfs/{pdf}', ReuploadPdfController::class)->name('pdfs.reupload');
Route::controller(ContactController::class)->group(function () {
    Route::get('/control-panel/contacts', 'index')->name('contacts.index');
    Route::get('/control-panel/contacts/{contact}', 'edit')->name('contacts.edit');
    Route::patch('/control-panel/contacts/{contact}', 'update')->name('contacts.update');
    Route::delete('/control-panel/contacts/{contact}', 'destroy')->name('contacts.delete');
});
Route::patch('/control-panel/reupload/contacts/{contact}', ReuploadContactController::class)->name('contacts.reupload');
Route::controller(CsvController::class)->group(function () {
    Route::get('/control-panel/csvs', 'index')->name('csvs.index');
});
Route::controller(ImportTransactionController::class)->group(function () {
    Route::get('/control-panel/import-transactions', 'index')->name('import-transactions.index');
});
Route::get('/control-panel/download/csv/{csv}', DownloadDatabaseCsvController::class)->name('download.db.csv');
Route::get('/control-panel/db/export', ExportDatabaseController::class)->name('db.export');
Route::post('/control-panel/db/import', ImportDatabaseController::class)->name('db.import');

Route::patch('/publish/pages/{page}', PublishPageController::class)->name('publish.pages');
Route::patch('/unpublish/pages/{page}', UnpublishPageController::class)->name('unpublish.pages');

Route::get('/files/download/audios/{id}', DownloadAudioController::class)->name('download.audios');
Route::get('/files/download/pdfs/{id}', DownloadPdfController::class)->name('download.pdfs');
Route::get('/files/download/images/{id}', DownloadImageController::class)->name('download.images');

Route::post('/files/signed-url', GetSignedURLController::class)->name('signed-url');

Route::get('/search/sources', SearchSourcesController::class)->name('search.sources');
Route::get('/search/authors', SearchAuthorsController::class)->name('search.authors');
Route::get('/search/editors', SearchEditorsController::class)->name('search.editors');
Route::get('/search/publishers', SearchPublishersController::class)->name('search.publishers');
Route::get('/search/conferences', SearchConferencesController::class)->name('search.conferences');
Route::get('/search/journals', SearchJournalsController::class)->name('search.journals');
Route::get('/search/audios', SearchAudiosController::class)->name('search.audios');
Route::get('/search/pdfs', SearchPdfsController::class)->name('search.pdfs');
Route::get('/search/images', SearchImagesController::class)->name('search.images');
Route::get('/search/locations', SearchLocationsController::class)->name('search.locations');
Route::get('/search/states', SearchStatesController::class)->name('search.states');
Route::get('/search/countries', SearchCountriesController::class)->name('search.countries');
Route::get('/search/tags', SearchTagsController::class)->name('search.tags');
