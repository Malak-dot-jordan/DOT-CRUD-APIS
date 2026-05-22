const User=require("../models/User");
// const bcrypt=require("bcrypt");
// const jwt=require("jsonwebtoken");

const authorization=(permission)=>{
return async(req,res,next)=>{
    const userRole=req.user.id;
    const user=await User.findById(userRole).populate("role");

    const checked=permission.includes(permission);
    if(!checked){
        return res.status(401).json({
            message:"unthorized."
        })
    }

}
}

module.exports=authorization;