<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TagController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TagResource::collection(Tag::orderBy('name')->get());
    }

    /**
     * 同名タグを再利用する。新規作成時は201、再利用時は200を返す。
     *
     * @return JsonResponse
     */
    public function store(StoreTagRequest $request): JsonResponse
    {
        $tag = Tag::firstOrCreate(['name' => trim($request->string('name')->toString())]);

        return response()->json(new TagResource($tag), $tag->wasRecentlyCreated ? 201 : 200);
    }
}
