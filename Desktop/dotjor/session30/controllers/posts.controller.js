const Post=require("../models/Post");
const User=require("../models/User");
const getAllPosts=async(req,res)=>{

    try{
        const posts=await Post.find().populate("postBy");
           res.status(200).json({
            message:"All posts fetching successfully",
            data:posts
        })

    }catch(err){
        res.status(500).json({
            message:"Server Error"
        
        })
    }

}

const createPost=async(req,res)=>{

    try{
const {userId}=req.params;
const {title,description}=req.body;
if(!userId){
    return res.status(400).json({
        message:"Please provide user ID"
    })
}
if(!title || !description){
    return res.status(400).json({
        message:"Please provide all required fields"
    })
}
const post=await Post.create({  
title,
description,
postBy:userId
})
res.status(201).json({
    message:"Post created successfully",
    data:post

})

const userExist=await User.findById(userId);
if(!userExist){
    return res.status(404).json({
        message:"User not found"
    })
}

    }catch(err){
     res.status(500).json
     ({
            message:"Server Error"
        })
    }



}

module.exports={
    getAllPosts ,
    createPost}