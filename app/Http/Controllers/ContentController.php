<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Content;
use Illuminate\Support\Facades\Log;

class ContentController extends Controller
{
    /**
     * Content types whose `extra` column is a plain text value typed into the form
     * (Hotline number, Background colour). Every other type stores the
     * project/section settings JSON in `extra`.
     */
    private const PLAIN_EXTRA_TYPES = ['settings', 'social'];

    /** A custom value typed in admin wins over its dropdown. */
    private function projectExtraValue(Request $request, string $dropdown, string $customField): ?string
    {
        $custom = trim((string) $request->input($customField, ''));
        if ($custom !== '') {
            return mb_substr($custom, 0, 80);
        }

        $value = trim((string) $request->input($dropdown, ''));
        return $value !== '' ? $value : null;
    }

    private function projectStatus(Request $request): ?string
    {
        return $this->projectExtraValue($request, 'extra_status', 'extra_custom_status');
    }

    private function projectAvailability(Request $request): ?string
    {
        return $this->projectExtraValue($request, 'extra_availability', 'extra_custom_availability');
    }

    private function projectAvailabilityText(Request $request): ?string
    {
        if ($this->projectAvailability($request) !== 'available') {
            return null;
        }
        $text = trim((string) $request->input('extra_availability_text', ''));
        return $text !== '' ? mb_substr($text, 0, 120) : null;
    }

    private function projectFacing(Request $request): ?string
    {
        return $this->projectExtraValue($request, 'extra_facing', 'extra_custom_facing');
    }

    public function store(Request $request)
    {

        if ($request->filled('extra_map')) { // filled() মানে হলো যদি খালি না থাকে
            $mapUrl = $request->input('extra_map');

            if (!str_contains($mapUrl, 'google.com/maps/embed')) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Invalid Google Map URL! Please provide the correct "src" link from Google Maps Embed code, or leave it empty.');
            }
        }
        // ── Thumbnail ──────────────────────────────────────────────
        if ($request->hasFile('img_path')) {
            $path = $this->uploadImage($request->file('img_path'));
        } else {
            $path = null;
        }

        // ── Multiple Images ────────────────────────────────────────
        $paths = [];
        if ($request->hasFile('img_paths')) {
            foreach ($request->file('img_paths') as $file) {
                $paths[] = $this->uploadImage($file);
            }
        } else {
            $paths = null;
        }

        // ── Video ──────────────────────────────────────────────────
        $video_path = null;
        if ($request->hasFile('video_path')) {
            $video_path = $this->uploadVideo($request->file('video_path'));
        }

        // ── Extra JSON ─────────────────────────────────────────────
        $sizes     = array_values(array_filter(
            $request->input('extra_size', []),
            fn($v) => trim($v) != ''
        ));
        $sizeValue = count($sizes) == 1 ? $sizes[0] : (count($sizes) > 1 ? $sizes : null);

        $extra = json_encode([
            'status'          => $this->projectStatus($request),
            'availability'    => $this->projectAvailability($request),
            'sold_out'        => $this->projectAvailability($request) === 'sold-out',
            'availability_text' => $this->projectAvailabilityText($request),
            'size'            => $sizeValue,
            'building_height' => $request->input('extra_height'),
            'facing'          => $this->projectFacing($request),
            'featured'        => $request->input('extra_featured') == 'true',
            'map_url'         => $request->input('extra_map'),

            'status_body'     => $request->input('extra_status_body', '1'),
            'title_body'    => $request->input('extra_title_body'),
            'status_body_2'   => $request->input('extra_status_body_2', '1'),
            'title_body_2'  => $request->input('extra_title_body_2'),
            'status_body_3'   => $request->input('extra_status_body_3', '1'),
            'title_body_3'  => $request->input('extra_title_body_3'),
            'status_body_4'   => $request->input('extra_status_body_4', '1'),
            'title_body_4'  => $request->input('extra_title_body_4'),
            'custom_fields' => $this->customFields($request),
            'features'      => $this->featureList($request),
        ]);

        $this->makeHeroCopy($request->input('type'), $paths ?? []);

        // ── Save ───────────────────────────────────────────────────
        Content::create([
            'type'             => $request->input('type'),
            'parent_id'        => $request->input('parent_id'),
            'name'             => $request->input('name'),
            'title'            => $request->input('title'),
            'short'            => $request->input('short'),
            'img_path'         => $path,
            'img_paths'        => json_encode($paths),
            'video_path'       => $video_path,
            'body'             => $request->input('body'),
            'body_2'           => $request->input('body_2'),
            'body_3'           => $request->input('body_3'),
            'body_4'           => $request->input('body_4'),
            'meta_title'       => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords'    => $request->input('meta_keywords'),
            'url'              => $request->input('url'),
            'start_date'       => $request->input('start_date'),
            'end_date'         => $request->input('end_date'),
            'location'         => $request->input('location'),
            'extra'            => in_array($request->input('type'), self::PLAIN_EXTRA_TYPES, true) ? $request->input('extra') : $extra,
            'status'           => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->back()->with('status', $request->input('type') . ' created successfully!');
    }
    public function update(Request $request)
    {

        if ($request->filled('extra_map')) { // filled() মানে হলো যদি খালি না থাকে
            $mapUrl = $request->input('extra_map');


            if (!str_contains($mapUrl, 'google.com/maps/embed')) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Invalid Google Map URL! Please provide the correct "src" link from Google Maps Embed code, or leave it empty.');
            }
        }
        $content = Content::find($request->input('id'));

        // ── Thumbnail ──────────────────────────────────────────────
        if ($request->boolean('delete_img_path')) {
            if ($content->img_path && file_exists(public_path($content->img_path))) {
                unlink(public_path($content->img_path));
                \App\Support\ImageOptimizer::deleteCopies($content->img_path);
            }
            $path = null;
        } elseif ($request->hasFile('img_path')) {
            if ($content->img_path && file_exists(public_path($content->img_path))) {
                unlink(public_path($content->img_path));
                \App\Support\ImageOptimizer::deleteCopies($content->img_path);
            }
            $path = $this->uploadImage($request->file('img_path'));
        } else {
            $path = $content->img_path;
        }

        // ── Multiple Images ────────────────────────────────────────
        // DB থেকে existing paths নাও — json_decode false হলে empty array fallback
        $existingPaths = json_decode($content->img_paths, true);
        if (!is_array($existingPaths)) {
            $existingPaths = [];
        }

        // 1. আগে delete করো (original index দিয়ে, reorder এর আগে)
        $deleteIndexes = $request->input('delete_images', []);
        foreach ($deleteIndexes as $index) {
            $index = (int)$index;
            if (isset($existingPaths[$index])) {
                $filePath = public_path($existingPaths[$index]);
                if (file_exists($filePath)) {
                    unlink($filePath);
                    \App\Support\ImageOptimizer::deleteCopies($existingPaths[$index]);
                }
                unset($existingPaths[$index]);
            }
        }

        // 2 + 3. Final order of the photos.
        //  New form: "image_order" lists every photo in the order shown on screen
        //            ("e2,n0,e0,n1": eX = saved photo X, nX = X-th newly uploaded file),
        //            so a new photo can be the cover and nothing has to be deleted first.
        //  Old form (no image_order): reorder with existing_order, then append new uploads.
        if ($request->filled('image_order')) {
            $uploaded = $request->file('img_paths') ?? [];
            if (!is_array($uploaded)) {
                $uploaded = [$uploaded];
            }
            $newPaths = [];
            foreach (array_values($uploaded) as $k => $file) {
                if ($file && $file->isValid()) {
                    $newPaths[$k] = $this->uploadImage($file);
                }
            }

            $final = [];
            $usedExisting = [];
            $usedNew = [];
            foreach (array_filter(explode(',', $request->input('image_order'))) as $token) {
                $token = trim($token);
                $num   = (int) substr($token, 1);
                if ($token !== '' && $token[0] === 'e' && isset($existingPaths[$num]) && !isset($usedExisting[$num])) {
                    $final[] = $existingPaths[$num];
                    $usedExisting[$num] = true;
                } elseif ($token !== '' && $token[0] === 'n' && isset($newPaths[$num]) && !isset($usedNew[$num])) {
                    $final[] = $newPaths[$num];
                    $usedNew[$num] = true;
                }
            }
            // Safety net: never lose a photo that was not mentioned in the order.
            foreach ($existingPaths as $idx => $path) {
                if (!isset($usedExisting[$idx])) {
                    $final[] = $path;
                }
            }
            foreach ($newPaths as $k => $path) {
                if (!isset($usedNew[$k])) {
                    $final[] = $path;
                }
            }
            $existingPaths = $final;
        } else {
            // 2. existing_order অনুযায়ী reorder করো
            if ($request->filled('existing_order')) {
                $order     = explode(',', $request->input('existing_order'));
                $reordered = [];
                foreach ($order as $idx) {
                    $idx = (int)$idx;
                    if (isset($existingPaths[$idx])) {
                        $reordered[] = $existingPaths[$idx];
                    }
                }
                $existingPaths = $reordered;
            } else {
                $existingPaths = array_values($existingPaths);
            }

            // 3. নতুন upload append করো
            //    hasFile() চেক করার আগে নিশ্চিত করো file আছে কিনা
            if ($request->hasFile('img_paths')) {
                $uploadedFiles = $request->file('img_paths');
                // single file হলেও array হিসেবে handle করো
                if (!is_array($uploadedFiles)) {
                    $uploadedFiles = [$uploadedFiles];
                }
                foreach ($uploadedFiles as $file) {
                    if ($file && $file->isValid()) {
                        $existingPaths[] = $this->uploadImage($file);
                    }
                }
            }
        }

        // existingPaths empty হলেও null না করে empty array রাখো
        // তাহলে পরে আবার image add করা যাবে
        $paths = json_encode($existingPaths);
        $this->makeHeroCopy($request->input('type'), $existingPaths);

        // ── Video ──────────────────────────────────────────────────
        if ($request->boolean('delete_video')) {
            if ($content->video_path && file_exists(public_path($content->video_path))) {
                unlink(public_path($content->video_path));
            }
            $video_path = null;
        } elseif ($request->hasFile('video_path')) {
            if ($content->video_path && file_exists(public_path($content->video_path))) {
                unlink(public_path($content->video_path));
            }
            $video_path = $this->uploadVideo($request->file('video_path'));
        } else {
            $video_path = $content->video_path;
        }

        // ── Extra JSON ─────────────────────────────────────────────
        $sizes     = array_values(array_filter(
            $request->input('extra_size', []),
            fn($v) => trim($v) !== ''
        ));
        $sizeValue = count($sizes) === 1 ? $sizes[0] : (count($sizes) > 1 ? $sizes : null);

        $extra = json_encode([
            'status'          => $this->projectStatus($request),
            'availability'    => $this->projectAvailability($request),
            'sold_out'        => $this->projectAvailability($request) === 'sold-out',
            'availability_text' => $this->projectAvailabilityText($request),
            'size'            => $sizeValue,
            'building_height' => $request->input('extra_height'),
            'facing'          => $this->projectFacing($request),
            'featured'        => $request->input('extra_featured') === 'true',
            'map_url'         => $request->input('extra_map'),

            'status_body'     => $request->input('extra_status_body'),
            'title_body'    => $request->input('extra_title_body'),
            'status_body_2'   => $request->input('extra_status_body_2'),
            'title_body_2'  => $request->input('extra_title_body_2'),
            'status_body_3'   => $request->input('extra_status_body_3'),
            'title_body_3'  => $request->input('extra_title_body_3'),
            'status_body_4'   => $request->input('extra_status_body_4'),
            'title_body_4'  => $request->input('extra_title_body_4'),
            'custom_fields' => $this->customFields($request),
            'features'      => $this->featureList($request),
        ]);

        // ── Save ───────────────────────────────────────────────────
        $content->update([
            'type'             => $request->input('type'),
            'parent_id'        => $request->input('parent_id'),
            'name'             => $request->input('name'),
            'title'            => $request->input('title'),
            'short'            => $request->input('short'),
            'img_path'         => $path,
            'img_paths'        => $paths,
            'video_path'       => $video_path,
            'body'             => $request->input('body'),
            'body_2'           => $request->input('body_2'),
            'body_3'           => $request->input('body_3'),
            'body_4'           => $request->input('body_4'),
            'meta_title'       => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords'    => $request->input('meta_keywords'),
            'url'              => $request->input('url'),
            'start_date'       => $request->input('start_date'),
            'end_date'         => $request->input('end_date'),
            'location'         => $request->input('location'),
            'extra'            => in_array($request->input('type'), self::PLAIN_EXTRA_TYPES, true) ? $request->input('extra') : $extra,
            'status'           => $request->input('status', 0),
        ]);

        return redirect()->back()->with('status', $request->input('type') . ' updated successfully!');
    }
    public function toggleStatus($id)
    {
        $content = Content::findOrFail($id);
        $content->status = $content->status == 1 ? 0 : 1;
        $content->save();

        return response()->json(['status' => (int) $content->status]);
    }

    public function destroy($type, $id)
    {
        // Delete the content instance
        Content::find($id)->delete();

        return redirect()->back()->with('status', $type . ' deleted successfully!');
    }
    public function edit($type, $id)
    {
        $content = Content::findOrFail($id);

        if ($type === 'project') {

            $extra    = json_decode($content->extra ?? '{}', true) ?? [];
            $imgPaths = json_decode($content->img_paths ?? '[]', true) ?? [];

            return view('backend.content.edit-project', compact('content', 'type', 'extra', 'imgPaths'));
        }

        return view('backend.content.update', compact('content', 'type'));
    }
    public function create($type)
    {
        if ($type === 'project') {
            return view('backend.content.project', compact('type'));
        }

        return view('backend.content.create', compact('type'));
    }
    public function index($type)
    {
        $datas = Content::where('type', $type)->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        return view('backend.content.index', compact('datas', 'type'));
    }
    public function show($id)
    {
        $content = Content::find($id);
        return view('backend.content.show', compact('content'));
    }
    /** A project's first photo is the picture at the top of its page, so phones get a lighter copy. */
    private function makeHeroCopy(?string $type, array $paths): void
    {
        $first = array_values($paths)[0] ?? null;
        if ($type === 'project' && is_string($first) && !\App\Support\ImageOptimizer::mobile($first)) {
            \App\Support\ImageOptimizer::makeMobile($first);
        }
    }

    public function uploadImage($image)
    {
        // Keep the original name readable but make it unique, otherwise two uploads called
        // "1.jpg" silently overwrite each other (even across different projects).
        $original = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        $ext      = strtolower($image->getClientOriginalExtension() ?: 'jpg');
        $safe     = trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', $original), '-') ?: 'image';
        $imageName = \Illuminate\Support\Str::limit($safe, 60, '') . '-' . date('ymd-His') . '-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5)) . '.' . $ext;
        $image->move(public_path('images'), $imageName);

        // Large photos are saved as a lighter WebP; if that is not possible the original is kept.
        $webpName = pathinfo($imageName, PATHINFO_FILENAME) . ($ext === 'webp' ? '-opt' : '') . '.webp';
        if (in_array($ext, ['jpg', 'jpeg', 'jfif', 'png', 'webp'], true)
            && \App\Support\ImageOptimizer::toWebp(public_path('images/' . $imageName), public_path('images/' . $webpName))) {
            @unlink(public_path('images/' . $imageName));
            $imageName = $webpName;
        }

        // extra copy for cards and thumbnails
        \App\Support\ImageOptimizer::makeSmall('images/' . $imageName);

        return 'images/' . $imageName;
    }

    public function uploadVideo($video)
    {
        $videoName = $video->getClientOriginalName();
        $video->move(public_path('videos'), $videoName);

        return 'videos/' . $videoName;
    }
    /**
     * Custom Name / Value rows from the Project Details form, saved as extra['custom_fields'].
     * The key is generated from the Name (rera no -> rera_no) and made unique (rera_no, rera_no_2, ...).
     * Rows without a Name are skipped.
     */
    private function customFields(Request $request): array
    {
        $names  = (array) $request->input('custom_name', []);
        $values = (array) $request->input('custom_value', []);

        $fields = [];
        $used   = [];
        foreach ($names as $i => $rawName) {
            $name = trim((string) $rawName);
            if ($name === '') {
                continue;
            }

            $base = \Illuminate\Support\Str::slug($name, '_') ?: 'field';
            $key  = $base;
            $n    = 2;
            while (isset($used[$key])) {
                $key = $base . '_' . $n++;
            }
            $used[$key] = true;

            $fields[] = [
                'key'   => $key,
                'name'  => $name,
                'value' => trim((string) ($values[$i] ?? '')),
            ];
        }

        return $fields;
    }

    /** Featured-feature text entries from the Project Details form (blank rows dropped). */
    private function featureList(Request $request): array
    {
        $items = array_map(fn($v) => trim((string) $v), (array) $request->input('extra_features', []));

        return array_values(array_filter($items, fn($v) => $v !== ''));
    }

    public function reorder(Request $request)
    {
        $order = $request->order;
        foreach ($order as $index => $id) {
            Content::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        return response()->json(['status' => 'success']);
    }
}

