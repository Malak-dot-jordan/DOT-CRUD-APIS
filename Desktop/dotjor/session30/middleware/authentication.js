const authenticate=async(req,res,next)=>{

const authorizationHeader=req.headers.authorization;
if(!authorizationHeader){
    return res.status(401).json({
        message:"Authorization header missing"
    })
}
const token=authorizationHeader.split(" ")[1];
if(!token){
    return res.status(401).json({
        message:"Token missing"
    })  }
try{
    const decoded=jwt.verify(token,process.env.JWT_SECRET);
    req.user=decoded;
    next();
}
catch(err){
    return res.status(401).json({
        message:"Invalid token"
    })
}
}
module.exports=authenticate;