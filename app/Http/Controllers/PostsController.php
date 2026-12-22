<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * GET request ke Web Service JSON
     */
    public function getRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/json'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);

        if (is_array($response) && isset($response['data']) && is_array($response['data'])) {
            $items = $response['data'];
        } elseif (is_array($response)) {
            $items = $response;
        } else {
            $items = [];
        }

        return view('posts/getRequestJson', ['results' => $items]);
    }

    /**
     * POST request ke Web Service JSON
     */
    public function postRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/json', 'Content-Type: application/json'];

        $data = [
            'title'   => 'Ini adalah Title',
            'content' => 'Ini adalah Content',
            'status'  => 'published',
            'user_id' => '1',
        ];

        $dataJSON = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);

        if (is_array($response) && isset($response['data']) && is_array($response['data'])) {
            $item = $response['data'];
        } elseif (is_array($response)) {
            $item = $response;
        } else {
            $item = [];
        }

        return view('posts/postRequestJson', ['result' => $item]);
    }

    /**
     * GET request ke Web Service XML
     */
    public function getRequestXml(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/xml'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        curl_close($ch);

        // Ubah teks XML menjadi object PHP
        libxml_use_internal_errors(true);
        $parsedXml = simplexml_load_string($result);

        $response = [];
        if ($parsedXml !== false) {
            
            $list = isset($parsedXml->data) ? $parsedXml->data : $parsedXml;

            foreach ($list->children() as $item) {
                array_push($response, array(
                    'id'         => (string) $item->id,
                    'user_id'    => (string) $item->user_id,
                    'title'      => (string) $item->title,
                    'content'    => (string) $item->content,
                    'status'     => (string) $item->status,
                    'created_at' => (string) $item->created_at,
                    'updated_at' => (string) $item->updated_at,
                ));
            }
        }

        return view('posts/getRequestXml', ['results' => $response]);
    }

    /**
     * POST request ke Web Service XML
     */
    public function postRequestXml(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/xml'];

        $data = array(
            'title'   => 'Ini adalah Title',
            'content' => 'Ini adalah Content',
            'status'  => 'published',
            'user_id' => '1',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Kirim data sebagai form (otomatis menjadi request POST)
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        $result = curl_exec($ch);
        curl_close($ch);

        libxml_use_internal_errors(true);
        $parsedXml = simplexml_load_string($result);

        $response = [];
        if ($parsedXml !== false) {
            
            $node = isset($parsedXml->id) ? $parsedXml : $parsedXml->children()[0];

            if ($node !== null) {
                $response = array(
                    'id'         => (string) $node->id,
                    'user_id'    => (string) $node->user_id,
                    'title'      => (string) $node->title,
                    'content'    => (string) $node->content,
                    'status'     => (string) $node->status,
                    'created_at' => (string) $node->created_at,
                    'updated_at' => (string) $node->updated_at,
                );
            }
        }

        return view('posts/postRequestXml', ['result' => $response]);
    }
}