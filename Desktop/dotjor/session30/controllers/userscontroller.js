const Role = require("../models/Role");
const User=require("../models/User");
const bcrypt=require("bcrypt");
const jwt=require("jsonwebtoken");

const getAllUser=async (req,res)=>{
try{
        
const users=await User.find({isDeleted:false}).select("-password").limit(2);
res.status(200).json({
    message:" all users fetching successfully",
    data:users
})
}catch(err){

res.status(500).json({
message:"internal server Error"

})

}
}

//getUserBasedID
const getUserBasedID=async(req,res)=>{
     console.log("route works");
    try{
       

const {id}=req.params;
if(!id){
    return res.status(400).json({
        message:"Please provide user ID"
    })
}
const user=await User.findById(id);
console.log(user);
if(!user){
    return res.status(404).json({
    message:"User not found"
    })
}
res.status(200).json({
    message:"User found successfully",
    data:user
})

    }catch(err){
        res.status(500).json({
            message:" server Error"
        
        })
    }
}


//getUserBasedEmail
const getUserBasedEmail=async(req,res)=>{
    try{
const{email}=req.query;
const user=await User.findOne({email})
if(!user){
    return res.status(404).json({
        message:"User email not found"
    })
}
res.status(200).json({
    message:"User found",
    data:user
})
    }catch(err){
    return res.status(500).json({
    message:err.message
})
    }
}

//register

const register=async(req,res)=>{
    try{

const {firstName,lastName,email,password}=req.body;
if(!firstName || !lastName || !email || !password){
    return res.status(400).json({
        message:"Please provide all required fields"
    })
}

const existingUser=await User.findOne({email});
// const existingUser=await User.getInfo(email);


if(existingUser){
    return res.status(409).json({
        message:"Email already exists"
    })
}
//old method
// const newUser=new User({
//     firstName,
//     lastName,
//     email,
//     password
// })
// await newUser.save();

const salt=process.env.SALT ;
// const hashedPassword=await bcrypt.hash(password,salt);
const role=await Role.findOne({name:"user"});


const user=await User.create({
    firstName,
    lastName,
    email,
    password:hashedPassword,
    role:role._id
})
res.status(201).json({
    message:"User registered successfully",
    data:user
})

    }catch(err){
            console.log(err);

        res.status(500).json({
            message:err.message
        
        })
    }
}

//login
const Login=async(req,res)=>{

    try{
const {email,password}=req.body;
const user=await User.findOne({email});
if(!user){
    return res.status(404).json({
        message:"User not found"
    })
}
const isPasswordValid=await bcrypt.compare(password,user.password);
// const isPasswordValid=await user.comparePassword(password);
if(!isPasswordValid){
    return res.status(401).json({
        message:"Invalid password"
    })
}
if(!isPasswordValid){
    return res.status(404).json({
        message:" password incorrect"
    })
}

const payload={
    id:user._id,
    email:user.email,
    role:user.role.name
}

const generateToken=jwt.sign(payload,process.env.JWT_SECRET,{expiresIn:"1h"})




res.status(200).json({
    message:"Login successful",
    data:user,
    token:generateToken
})

  }catch(err){
        res.status(500).json({
            message:"Server Error"
        
        })
    }
}





const updateUser=async(req,res)=>{

    try{
        const {id}=req.params;
        const {firstName,lastName,email}=req.body;
        if(!id){
            return res.status(400).json({
                message:"Please provide user ID"
            })
        }
        // const user=await User.findByIdAndUpdate(id,{
        //     firstName,
        //     lastName,
        //     email
        // },{new:true})
        //  const user=await User.updateOne({_id:id},{firstName,lastName,email},{new:true})
        
                 const user=await User.findOneAndUpdate({_id:id},{firstName,lastName,email},{new:true})

        if(!user){
            return res.status(404).json({
                message:"User not found"
            })
        }
       
        await user.save();  

    }catch(err){
        res.status(500).json({
            message:"Server Error"
        
        })
    }
}

const deleteUser=async(req,res)=>{

    try{
        const {id}=req.params;
        if(!id){
            return res.status(400).json({
                message:"Please provide user ID"
            })
        }
        const user=await User.findByIdAndDelete(id);
        if(!user){
            return res.status(404).json({
                message:"User not found"
            })
        }
        res.status(200).json({
            message:"User deleted successfully",
            data:user
        })

    }catch(err){
        res.status(500).json({
            message:"Server Error"
        
        })
    }
}

const deleteUserSoft=async(req,res)=>{

    try{
        const {id}=req.params;
        if(!id){
            return res.status(400).json({
                message:"Please provide user ID"
            })
        }
        const user=await User.findByIdAndUpdate(id,{isDeleted:true},{new:true});
        if(!user){
            return res.status(404).json({
                message:"User not found"
            })
        }
        res.status(200).json({
            message:"User deleted successfully",
            data:user
        })

    }catch(err){
        res.status(500).json({
            message:"Server Error"
        
        })
    }
}



























module.exports={
    getAllUser,
    getUserBasedID,
    getUserBasedEmail,
    register,
    updateUser,
    deleteUser,
    deleteUserSoft,
    Login
}


