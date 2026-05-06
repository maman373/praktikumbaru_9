<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->library('form_validation');
        $this->load->library('upload');
    }

    /**
     * Display all posts
     */
    public function index()
    {
        $data['posts'] = $this->Post_model->get_all();  // Get all posts from the model
        $this->load->view('posts/index', $data);         // Load the index view
    }

    /**
     * Create a new post
     */
    public function create()
    {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('author', 'Author', 'required');
        $this->form_validation->set_rules('article', 'Article', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('posts/create');  // Load create view if validation fails
        } else {
            // Handle image upload
            $config['upload_path'] = './uploads/posts/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;  // Maximum file size 2MB
            $this->upload->initialize($config);

            if ($this->upload->do_upload('userfile')) {
                $file_data = $this->upload->data();
                $image_path = $file_data['file_name'];  // Get the uploaded file name
            } else {
                $image_path = NULL;  // If no image uploaded, set image_path as NULL
            }

            // Insert new post into the database
            $this->Post_model->insert([
                'title' => $this->input->post('title'),
                'author' => $this->input->post('author'),
                'article' => $this->input->post('article'),
                'image' => $image_path,  // Save the image path
            ]);

            redirect('posts');  // Redirect to the posts list page after creating
        }
    }

    /**
     * View a post's details
     */
    public function show($id)
    {
        $data['post'] = $this->Post_model->get_by_id($id);  // Get post by ID
        if (empty($data['post'])) {
            show_404();  // Show 404 error if post is not found
        }
        $this->load->view('posts/show', $data);  // Load show view for the post
    }

    /**
     * Edit a post
     */
    public function edit($id)
    {
        $data['post'] = $this->Post_model->get_by_id($id);  // Get post data by ID

        if (empty($data['post'])) {
            show_404();  // Show 404 error if post is not found
        }

        // Form validation
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('author', 'Author', 'required');
        $this->form_validation->set_rules('article', 'Article', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('posts/edit', $data);  // Load edit form if validation fails
        } else {
            // Handle image upload
            $config['upload_path'] = './uploads/posts/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;  // Maximum file size 2MB
            $this->upload->initialize($config);

            if ($this->upload->do_upload('userfile')) {
                $file_data = $this->upload->data();
                $image_path = $file_data['file_name'];  // Get the uploaded file name
            } else {
                $image_path = $data['post']->image;  // Use existing image if no new image is uploaded
            }

            // Update the post data in the database
            $this->Post_model->update($id, [
                'title' => $this->input->post('title'),
                'author' => $this->input->post('author'),
                'article' => $this->input->post('article'),
                'image' => $image_path,  // Update the image path
            ]);

            redirect('posts');  // Redirect to the posts list page after updating
        }
    }

    /**
     * Delete a post
     */
    public function delete($id)
    {
        $this->Post_model->delete($id);  // Delete the post from the database
        redirect('posts');  // Redirect to the posts list page after deletion
    }
}